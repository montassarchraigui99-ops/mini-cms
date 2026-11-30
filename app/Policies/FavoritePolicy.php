<?php

namespace App\Policies;

use App\Models\Favorite;
use App\Models\User;

class FavoritePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isClient();
    }

    public function view(User $user, Favorite $favorite): bool
    {
        return $user->id === $favorite->client_id;
    }

    public function create(User $user): bool
    {
        return $user->isClient() && $user->isActiveAccount();
    }

    public function delete(User $user, Favorite $favorite): bool
    {
        return $user->id === $favorite->client_id;
    }
}
