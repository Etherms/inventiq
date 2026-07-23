<?php

namespace App\Services\Dashboard;

use App\Models\InventorySnapshot;
use Illuminate\Support\Carbon;

class InventorySnapshotService
{
    public function __construct(
        private readonly InventoryMetricsCalculator $calculator
    ) {
    }

    /**
     * Create or refresh today's inventory snapshot.
     */
    public function capture(?Carbon $date = null): InventorySnapshot
    {
        $date ??= now();

        $metrics = $this->calculator->calculate();

        return InventorySnapshot::query()->updateOrCreate(
            [
                'snapshot_date' => $date->toDateString(),
            ],
            $metrics
        );
    }
}