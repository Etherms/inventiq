<?php

namespace App\Services\Dashboard;

use App\Models\Product;

class InventoryMetricsCalculator
{
    public function calculate(): array
    {
        $totals = Product::query()
            ->selectRaw('
                COALESCE(SUM(stock * cost_price), 0) AS inventory_value,
                COALESCE(SUM(stock * selling_price), 0) AS potential_sales_value,
                COALESCE(
                    SUM(stock * (selling_price - cost_price)),
                    0
                ) AS potential_gross_profit
            ')
            ->first();

        $lowStockItems = Product::query()
            ->where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'reorder_level')
            ->count();

        $outOfStockItems = Product::query()
            ->where('stock', '<=', 0)
            ->count();

        return [
            'inventory_value' => round(
                (float) $totals->inventory_value,
                2
            ),

            'potential_sales_value' => round(
                (float) $totals->potential_sales_value,
                2
            ),

            'potential_gross_profit' => round(
                (float) $totals->potential_gross_profit,
                2
            ),

            'low_stock_items' => $lowStockItems,
            'out_of_stock_items' => $outOfStockItems,
        ];
    }
}