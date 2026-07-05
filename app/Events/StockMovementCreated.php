<?php

namespace App\Events;

use App\Models\StockMovement;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockMovementCreated implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(public StockMovement $movement)
    {
        $this->movement->load(['product', 'user']);
    }

    public function broadcastOn(): Channel
    {
        return new Channel('inventory');
    }

    public function broadcastAs(): string
    {
        return 'stock.movement.created';
    }

    public function broadcastWith(): array
    {
        return [
            'movement' => $this->movement,
            'message' => ($this->movement->user?->name ?? 'A user') .
                ' performed ' .
                ($this->movement->type === 'in' ? 'Stock In' : 'Stock Out') .
                ' for ' .
                ($this->movement->product?->name ?? 'a product') .
                '.',
        ];
    }
}