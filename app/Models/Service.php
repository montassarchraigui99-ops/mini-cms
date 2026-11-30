<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'supplier_id',
    'category_id',
    'title',
    'slug',
    'description',
    'price_amount',
    'price_type',
    'status',
    'rejection_reason',
    'image_path',
])]
class Service extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_SUSPENDED = 'suspended';

    public const PRICE_FIXED = 'fixed';

    public const PRICE_QUOTE = 'quote';

    protected function casts(): array
    {
        return [
            'price_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Service $service): void {
            if (blank($service->slug)) {
                $service->slug = Str::slug($service->title).'-'.Str::lower(Str::random(6));
            }
        });
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function priceLabel(): string
    {
        if ($this->price_type === self::PRICE_QUOTE || $this->price_amount === null) {
            return 'Sur devis';
        }

        return number_format((float) $this->price_amount, 2, ',', ' ').' '.config('servicehub.currency.symbol');
    }

    /**
     * @param  Builder<Service>  $query
     */
    public function scopeApproved(Builder $query): void
    {
        $query->where('status', self::STATUS_APPROVED);
    }
}
