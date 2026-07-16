<?php

namespace App\Http\Requests\Settings;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateProfileSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $targetUser = $this->route('user');

        return $targetUser instanceof User
            && Gate::allows('updateSettings', $targetUser);
    }

    public function rules(): array
    {
        /** @var User $targetUser */
        $targetUser = $this->route('user');

        $emailIsChanging = $this->input('email') !== $targetUser->email;

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($targetUser->id),
            ],

            'current_password' => [
                Rule::requiredIf($emailIsChanging),
                'nullable',
                'string',
                'current_password',
            ],

            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'remove_profile_photo' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' =>
                'Enter your current password to change the email address.',

            'current_password.current_password' =>
                'The password you entered is incorrect.',

            'profile_photo.max' =>
                'The profile picture must not be larger than 2MB.',

            'profile_photo.mimes' =>
                'The profile picture must be a JPG, PNG, or WebP image.',
        ];
    }
}