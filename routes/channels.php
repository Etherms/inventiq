<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel(
    'dashboard.inventory',
    function (User $user): bool {
        return true;
    }
);