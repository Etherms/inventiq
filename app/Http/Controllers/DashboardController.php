<?php

namespace App\Http\Controllers;

use App\Services\Dashboard\DashboardStatsService;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(
        DashboardStatsService $dashboardStatsService
    ): Response {
        return Inertia::render('Dashboard', [
            'dashboardStats' => $dashboardStatsService->getStats(),
        ]);
    }
}