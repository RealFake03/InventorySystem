<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = Product::query()
            ->selectRaw('COUNT(*) as total_products')
            ->selectRaw('COALESCE(SUM(stock_quantity), 0) as total_stock')
            ->selectRaw('COALESCE(SUM(unit_price * stock_quantity), 0) as total_value')
            ->selectRaw('COALESCE(SUM(CASE WHEN stock_quantity <= low_stock_threshold THEN 1 ELSE 0 END), 0) as low_stock_count')
            ->first();

        $recent = Product::with('category')
            ->latest()
            ->take(8)
            ->get();

        $attentionProducts = Product::with('category')
            ->lowOrOut()
            ->orderBy('stock_quantity')
            ->take(8)
            ->get();

        return view('dashboard', [
            'stats' => $stats,
            'recentProducts' => $recent,
            'attentionProducts' => $attentionProducts,
        ]);
    }
}
