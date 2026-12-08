<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('chat.user.{id}', function ($user, $id) {
    if ((int) $user->id !== (int) $id) {
        return false;
    }

    if ($user->isFarmer()) {
        return $user->hasActiveConsultation();
    }

    return $user->isExpert() || $user->isAdmin();
});

Broadcast::channel('chat.{farmerId}.{expertId}', function ($user, $farmerId, $expertId) {
    $farmer = User::find((int) $farmerId);
    $expert = User::find((int) $expertId);

    if (!$farmer || !$expert || !$farmer->isFarmer() || !$expert->isExpert()) {
        return false;
    }

    if ((int) $user->id === (int) $farmerId) {
        return $user->hasActiveConsultation();
    }

    if ((int) $user->id === (int) $expertId) {
        return true;
    }

    return false;
});
