<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'totalProducts' => Product::count(),
                'totalCategories' => Category::count(),
                'totalSuppliers' => Supplier::count(),
                'lowStockItems' => Product::whereColumn('stock', '<=', 'reorder_level')->count(),
            ],

            'stockMovementChart' => [
                'stockIn' => (int) StockMovement::where('type', 'in')->sum('quantity'),
                'stockOut' => (int) StockMovement::where('type', 'out')->sum('quantity'),
            ],

            'inventoryValueByCategory' => Category::with('products')
                ->get()
                ->map(fn ($category) => [
                    'name' => $category->name,
                    'value' => (float) $category->products->sum(
                        fn ($product) => $product->stock * $product->cost_price
                    ),
                ])
                ->filter(fn ($category) => $category['value'] > 0)
                ->values(),

            'productsByCategory' => Category::withCount('products')
                ->get()
                ->map(fn ($category) => [
                    'name' => $category->name,
                    'count' => (int) $category->products_count,
                ])
                ->filter(fn ($category) => $category['count'] > 0)
                ->values(),

            'productsBySupplier' => Supplier::withCount('products')
                ->get()
                ->map(fn ($supplier) => [
                    'name' => $supplier->name,
                    'count' => (int) $supplier->products_count,
                ])
                ->filter(fn ($supplier) => $supplier['count'] > 0)
                ->values(),

            'lowStockProducts' => Product::orderBy('stock')
                ->take(10)
                ->get()
                ->map(fn ($product) => [
                    'name' => $product->name,
                    'stock' => (int) $product->stock,
                ])
                ->values(),
        ]);
    }
}