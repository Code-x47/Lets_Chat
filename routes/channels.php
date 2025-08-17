<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{reciever_id}', function ($user, $reciever_id) {
    return (int) $user->id === (int) $reciever_id;
});
