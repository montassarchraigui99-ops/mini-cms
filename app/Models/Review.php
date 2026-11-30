<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['request_id', 'client_id', 'supplier_id', 'service_id', 'rating', 'comment', 'moderation_status', 'moderated_by', 'moderated_at'])]
class Review extends Model
{
    use HasFactory;

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_HIDDEN = 'hidden';

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'moderated_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn (Review $review): null => $review->refreshSupplierStats());
        static::deleted(fn (Review $review): null => $review->refreshSupplierStats());
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class, 'request_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function refreshSupplierStats(): void
    {
        $stats = static::query()
            ->where('supplier_id', $this->supplier_id)
            ->where('moderation_status', self::STATUS_PUBLISHED)
            ->selectRaw('AVG(rating) as average, COUNT(*) as total')
            ->first();

        SupplierProfile::query()
            ->where('user_id', $this->supplier_id)
            ->update([
                'rating_avg' => round((float) ($stats->average ?? 0), 2),
                'reviews_count' => (int) ($stats->total ?? 0),
            ]);
    }

    /**
     * @param  Builder<Review>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('moderation_status', self::STATUS_PUBLISHED);
    }
}
