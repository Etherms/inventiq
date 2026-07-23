<?php

namespace App\Services\Dashboard;

use App\Models\InventorySnapshot;
use Illuminate\Support\Carbon;

class DashboardStatsService
{
    private const METRIC_KEYS = [
        'inventory_value',
        'potential_sales_value',
        'potential_gross_profit',
        'low_stock_items',
        'out_of_stock_items',
    ];

    public function __construct(
        private readonly InventorySnapshotService $snapshotService
    ) {
    }

    public function getStats(
        ?Carbon $startDate = null,
        ?Carbon $endDate = null
    ): array {
        /*
         * Refresh today's snapshot before calculating the dashboard.
         */
        $this->snapshotService->capture();

        /*
         * Default period:
         * latest seven days, including today.
         */
        $currentEnd = ($endDate ?? today())
            ->copy()
            ->endOfDay();

        $currentStart = ($startDate ?? $currentEnd->copy()->subDays(6))
            ->copy()
            ->startOfDay();

        $periodDays = $currentStart->diffInDays($currentEnd) + 1;

        /*
         * Create an equal-length comparison period immediately
         * before the selected current period.
         */
        $previousEnd = $currentStart
            ->copy()
            ->subDay()
            ->endOfDay();

        $previousStart = $previousEnd
            ->copy()
            ->subDays($periodDays - 1)
            ->startOfDay();

        /*
         * Find the latest snapshot at or before the selected
         * current period's ending date.
         */
        $currentSnapshot = InventorySnapshot::query()
            ->whereDate(
                'snapshot_date',
                '<=',
                $currentEnd->toDateString()
            )
            ->latest('snapshot_date')
            ->first();

        /*
         * Find the latest snapshot at or before the previous
         * comparison period's ending date.
         */
        $previousSnapshot = InventorySnapshot::query()
            ->whereDate(
                'snapshot_date',
                '<=',
                $previousEnd->toDateString()
            )
            ->latest('snapshot_date')
            ->first();

        $selectedRange = $this->formatDateRange(
            $currentStart,
            $currentEnd
        );

        $comparisonRange = $this->formatDateRange(
            $previousStart,
            $previousEnd
        );

        return collect(self::METRIC_KEYS)
            ->mapWithKeys(function (string $key) use (
                $currentSnapshot,
                $previousSnapshot,
                $selectedRange,
                $comparisonRange
            ) {
                $currentValue = $currentSnapshot
                    ? (float) $currentSnapshot->{$key}
                    : 0;

                $previousValue = $previousSnapshot
                    ? (float) $previousSnapshot->{$key}
                    : null;

                $change = $this->calculateChange(
                    currentValue: $currentValue,
                    previousValue: $previousValue
                );

                return [
                    $key => [
                        'value' => $currentValue,
                        'percentage' => $change['percentage'],
                        'direction' => $change['direction'],

                        /*
                         * The selected date range.
                         */
                        'selectedRange' => $selectedRange,

                        /*
                         * The period used as the percentage baseline.
                         */
                        'dateRange' => $comparisonRange,

                        'hasComparison' => $previousValue !== null,
                    ],
                ];
            })
            ->all();
    }

    private function calculateChange(
        float $currentValue,
        ?float $previousValue
    ): array {
        if ($previousValue === null) {
            return [
                'percentage' => 0,
                'direction' => 'neutral',
            ];
        }

        if ($previousValue == 0.0) {
            if ($currentValue == 0.0) {
                return [
                    'percentage' => 0,
                    'direction' => 'neutral',
                ];
            }

            return [
                'percentage' => 100,
                'direction' => 'up',
            ];
        }

        $difference = $currentValue - $previousValue;

        if ($difference == 0.0) {
            return [
                'percentage' => 0,
                'direction' => 'neutral',
            ];
        }

        return [
            'percentage' => round(
                abs(($difference / $previousValue) * 100),
                1
            ),

            'direction' => $difference > 0
                ? 'up'
                : 'down',
        ];
    }

    private function formatDateRange(
        Carbon $start,
        Carbon $end
    ): string {
        if ($start->isSameMonth($end)) {
            return sprintf(
                '%s %s – %s',
                $start->format('F'),
                $start->format('j'),
                $end->format('j')
            );
        }

        return sprintf(
            '%s – %s',
            $start->format('M j'),
            $end->format('M j')
        );
    }
}