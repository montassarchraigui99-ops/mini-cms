<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\ServiceRequest;
use App\Models\User;

class ReviewPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Review $review): bool
    {
        return $review->moderation_status === Review::STATUS_PUBLISHED
            || $user->id === $review->client_id;
    }

    public function create(User $user, ServiceRequest $request): bool
    {
        if (! $user->isClient() || $user->id !== $request->client_id) {
            return false;
        }

        return $request->status === ServiceRequest::STATUS_COMPLETED
            && ! $request->review()->exists();
    }

    public function update(User $user, Review $review): bool
    {
        return false;
    }

    public function delete(User $user, Review $review): bool
    {
        return false;
    }

    public function hide(User $user, Review $review): bool
    {
        return false;
    }
}
