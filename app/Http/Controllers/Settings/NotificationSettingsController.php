<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\UpdateNotificationSettingsRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class NotificationSettingsController extends Controller
{
    public function update(
        UpdateNotificationSettingsRequest $request,
        User $user,
    ): RedirectResponse {
        $user
            ->notificationPreference()
            ->updateOrCreate(
                [],
                $request->validated(),
            );

        return back()->with(
            'success',
            'Notification preferences updated successfully.',
        );
    }
}