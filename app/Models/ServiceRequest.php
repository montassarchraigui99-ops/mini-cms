<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use InvalidArgumentException;

#[Fillable(['client_id', 'supplier_id', 'service_id', 'category_id', 'title', 'description', 'desired_date', 'status'])]
class ServiceRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_QUOTED = 'quoted';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_QUOTED,
        self::STATUS_ACCEPTED,
        self::STATUS_IN_PROGRESS,
        self::STATUS_COMPLETED,
        self::STATUS_REJECTED,
        self::STATUS_CANCELLED,
    ];

    /**
     * @var array<string, array<int, string>>
     */
    public const ALLOWED_TRANSITIONS = [
        self::STATUS_PENDING => [self::STATUS_QUOTED, self::STATUS_CANCELLED],
        self::STATUS_QUOTED => [self::STATUS_ACCEPTED, self::STATUS_CANCELLED],
        self::STATUS_ACCEPTED => [self::STATUS_IN_PROGRESS],
        self::STATUS_IN_PROGRESS => [self::STATUS_COMPLETED],
        self::STATUS_COMPLETED => [],
        self::STATUS_REJECTED => [self::STATUS_PENDING],
        self::STATUS_CANCELLED => [],
    ];

    protected function casts(): array
    {
        return [
            'desired_date' => 'date',
        ];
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(RequestRecipient::class, 'request_id');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class, 'request_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(RequestStatusHistory::class, 'request_id');
    }

    public function conversation(): HasOne
    {
        return $this->hasOne(Conversation::class, 'request_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'request_id');
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'request_id');
    }

    public function isParticipant(User $user): bool
    {
        if ($user->id === $this->client_id || $user->id === $this->supplier_id) {
            return true;
        }

        return $this->recipients()
            ->where('supplier_id', $user->id)
            ->exists();
    }

    public function canBeReviewed(): bool
    {
        return $this->status === self::STATUS_COMPLETED && $this->review()->doesntExist();
    }

    public function transitionTo(string $status, ?User $actor = null): void
    {
        if (! in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException("Statut de demande inconnu : {$status}");
        }

        $previous = $this->status;

        if ($previous === $status) {
            return;
        }

        if (! in_array($status, self::ALLOWED_TRANSITIONS[$previous] ?? [], true)) {
            throw new InvalidArgumentException("Transition de demande invalide : {$previous} → {$status}");
        }

        $this->update(['status' => $status]);

        $this->histories()->create([
            'from_status' => $previous,
            'to_status' => $status,
            'actor_id' => $actor?->id,
        ]);

        if ($status === self::STATUS_QUOTED) {
            $this->notifyClient('Un fournisseur a envoyé un devis pour votre demande.');
        } elseif (in_array($status, [self::STATUS_ACCEPTED, self::STATUS_IN_PROGRESS, self::STATUS_COMPLETED], true)) {
            $this->notifyClient('Le statut de votre demande est passé à '.self::label($status).'.');
        }
    }

    public static function label(?string $status): string
    {
        return match ($status) {
            null => 'Non définie',
            self::STATUS_PENDING => 'En attente',
            self::STATUS_QUOTED => 'Devis reçu',
            self::STATUS_ACCEPTED => 'Acceptée',
            self::STATUS_IN_PROGRESS => 'En cours',
            self::STATUS_COMPLETED => 'Terminée',
            self::STATUS_REJECTED => 'Refusée',
            self::STATUS_CANCELLED => 'Annulée',
            default => $status,
        };
    }

    private function notifyClient(string $message): void
    {
        Notification::query()->create([
            'user_id' => $this->client_id,
            'type' => 'request_status',
            'message' => $message,
        ]);
    }

    /**
     * @param  Builder<ServiceRequest>  $query
     */
    public function scopeForClient(Builder $query, User $client): void
    {
        $query->where('client_id', $client->id);
    }
}
