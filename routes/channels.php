<?php

use Illuminate\Support\Facades\Broadcast;

// Register the auth route for private/presence channels
Broadcast::routes(['middleware' => ['auth:api']]);


// Define your private channel
Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
