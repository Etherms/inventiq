<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\UpdateProfileSettingsRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProfileSettingsController extends Controller
{
    public function update(
        UpdateProfileSettingsRequest $request,
        User $user,
    ): RedirectResponse {
        $validated = $request->validated();

        $newPhotoPath = null;
        $oldPhotoPath = $user->profile_photo_path;

        try {
            if ($request->hasFile('profile_photo')) {
                $newPhotoPath = $request
                    ->file('profile_photo')
                    ->store('profile-photos', 'public');
            }

            DB::transaction(function () use (
                $user,
                $validated,
                $newPhotoPath
            ): void {
                $user->name = $validated['name'];
                $user->email = $validated['email'];

                if ($newPhotoPath) {
                    $user->profile_photo_path = $newPhotoPath;
                } elseif ($validated['remove_profile_photo'] ?? false) {
                    $user->profile_photo_path = null;
                }

                $user->save();
            });
        } catch (Throwable $exception) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            report($exception);

            return back()->withErrors([
                'profile' =>
                    'The profile could not be updated. Please try again.',
            ]);
        }

        $shouldDeleteOldPhoto =
            $oldPhotoPath
            && (
                $newPhotoPath
                || ($validated['remove_profile_photo'] ?? false)
            );

        if ($shouldDeleteOldPhoto) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return back()->with(
            'success',
            'Profile updated successfully.',
        );
    }
}