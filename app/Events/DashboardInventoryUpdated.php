<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DashboardInventoryUpdated implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public array $stats
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('dashboard.inventory'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'dashboard.inventory.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'stats' => $this->stats,
        ];
    }
}