<?php

namespace App\Console\Commands;

use App\Services\Dashboard\InventorySnapshotService;
use Illuminate\Console\Command;

class CaptureInventorySnapshot extends Command
{
    protected $signature = 'inventory:capture-snapshot';

    protected $description = 'Capture the current inventory dashboard values';

    public function handle(
        InventorySnapshotService $snapshotService
    ): int {
        $snapshotService->capture();

        $this->info('Inventory snapshot captured.');

        return self::SUCCESS;
    }
}