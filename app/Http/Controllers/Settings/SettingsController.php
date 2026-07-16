<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    /**
     * Display the authenticated user's settings.
     */
    public function index(Request $request): Response
    {
        return $this->renderSettings($request->user());
    }

    /**
     * Display another user's settings.
     *
     * Only administrators or the user themselves may access this.
     */
    public function edit(User $user): Response
    {
        Gate::authorize('updateSettings', $user);

        return $this->renderSettings($user);
    }

    private function renderSettings(User $user): Response
    {
        $notificationPreference = $user
            ->notificationPreference()
            ->firstOrCreate([], [
                'low_stock_alerts' => true,
                'email_notifications' => true,
                'desktop_notifications' => true,
            ]);

        return Inertia::render('Users/Settings', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'profile_photo_url' => $user->profile_photo_url,
            ],

            'notificationPreferences' => [
                'low_stock_alerts' =>
                    $notificationPreference->low_stock_alerts,

                'email_notifications' =>
                    $notificationPreference->email_notifications,

                'desktop_notifications' =>
                    $notificationPreference->desktop_notifications,
            ],

            'connections' => [],
        ]);
    }
}