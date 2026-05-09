<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| FIX: This file was missing, so broadcasting routes were not registered
| which caused Pusher channel authorization to fail
|
*/

// Public channel - can be listened to without authentication (for admin/blood-bank requests)
Broadcast::channel('blood-requests', function () {
    return true; // Public channel - authentication not required
});
