<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'low_stock_alerts',
        'email_notifications',
        'desktop_notifications',
    ];

    protected function casts(): array
    {
        return [
            'low_stock_alerts' => 'boolean',
            'email_notifications' => 'boolean',
            'desktop_notifications' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}