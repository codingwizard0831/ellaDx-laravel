<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chats.users.{senderId}', function ($user, $senderId) {
    return $user->ehr_id === $senderId;
}, ['guards' => ['api']]);
