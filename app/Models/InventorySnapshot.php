<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventorySnapshot extends Model
{
    protected $fillable = [
        'snapshot_date',
        'inventory_value',
        'potential_sales_value',
        'potential_gross_profit',
        'low_stock_items',
        'out_of_stock_items',
    ];

    protected function casts(): array
    {
        return [
            'snapshot_date' => 'date',
            'inventory_value' => 'decimal:2',
            'potential_sales_value' => 'decimal:2',
            'potential_gross_profit' => 'decimal:2',
            'low_stock_items' => 'integer',
            'out_of_stock_items' => 'integer',
        ];
    }
}