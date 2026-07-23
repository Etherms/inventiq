<?php

namespace App\Actions\Dashboard;

use App\Events\DashboardInventoryUpdated;
use App\Services\Dashboard\DashboardStatsService;

class BroadcastDashboardInventory
{
    public function __construct(
        private readonly DashboardStatsService $dashboardStatsService
    ) {
    }

    public function handle(): void
    {
        $stats = $this->dashboardStatsService->getStats();

        DashboardInventoryUpdated::dispatch($stats);
    }
}