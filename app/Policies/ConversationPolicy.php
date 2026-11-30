<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\ServiceRequest;
use App\Models\User;

class ConversationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Conversation $conversation): bool
    {
        return $conversation->hasParticipant($user);
    }

    public function create(User $user, ServiceRequest $request): bool
    {
        return $request->isParticipant($user);
    }

    public function send(User $user, Conversation $conversation): bool
    {
        return $conversation->hasParticipant($user);
    }
}
