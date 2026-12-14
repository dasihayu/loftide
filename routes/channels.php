<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function (User $user, string $id): bool {
    return (string) $user->id === $id;
});

Broadcast::channel('support.agents', function (User $user): bool {
    return $user->exists;
});

Broadcast::channel('support.agent.{id}', function (User $user, string $id): bool {
    return (string) $user->id === $id;
});
