<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var int $totalProducts */
        $totalProducts = Product::count();

        /** @var int $inStock */
        $inStock = Product::inStock()->count();

        /** @var int $lowStock */
        $lowStock = Product::lowStock()->count();

        /** @var int $outOfStock */
        $outOfStock = Product::outOfStock()->count();

        $stats = [
            'total_products' => $totalProducts,
            'in_stock'       => $inStock,
            'low_stock'      => $lowStock,
            'out_of_stock'   => $outOfStock,
            'total_value'    => Product::query()->sum(DB::raw('price * stock_quantity')),
        ];

        $lowStockProducts = Product::lowStock()->with('category')->limit(5)->get();
        $recentProducts   = Product::with('category')->latest()->limit(6)->get();
        $categories       = Category::withCount('products')->get();

        return view('dashboard.index', compact('stats', 'lowStockProducts', 'recentProducts', 'categories'));
    }
}
