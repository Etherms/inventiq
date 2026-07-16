<?php

namespace App\Http\Requests\Settings;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateNotificationSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $targetUser = $this->route('user');

        return $targetUser instanceof User
            && Gate::allows('updateSettings', $targetUser);
    }

    public function rules(): array
    {
        return [
            'low_stock_alerts' => [
                'required',
                'boolean',
            ],

            'email_notifications' => [
                'required',
                'boolean',
            ],

            'desktop_notifications' => [
                'required',
                'boolean',
            ],
        ];
    }
}