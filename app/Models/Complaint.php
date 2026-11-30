<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['client_id', 'request_id', 'subject', 'description', 'status', 'admin_id', 'decision'])]
class Complaint extends Model
{
    use HasFactory;

    public const STATUS_RECEIVED = 'received';

    public const STATUS_UNDER_REVIEW = 'under_review';

    public const STATUS_INFO_REQUESTED = 'info_requested';

    public const STATUS_RESOLVED = 'resolved';

    public const STATUS_CLOSED = 'closed';

    public const STATUSES = [
        self::STATUS_RECEIVED,
        self::STATUS_UNDER_REVIEW,
        self::STATUS_INFO_REQUESTED,
        self::STATUS_RESOLVED,
        self::STATUS_CLOSED,
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class, 'request_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * @param  Builder<Complaint>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereNotIn('status', [self::STATUS_RESOLVED, self::STATUS_CLOSED]);
    }
}
