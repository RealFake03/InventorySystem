<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportsController extends Controller
{
    public function index(): View
    {
        $totals = Product::query()
            ->selectRaw('COUNT(*) as product_count')
            ->selectRaw('COALESCE(SUM(stock_quantity), 0) as units_sum')
            ->selectRaw('COALESCE(SUM(unit_price * stock_quantity), 0) as inventory_value')
            ->selectRaw('COALESCE(SUM(CASE WHEN stock_quantity <= low_stock_threshold THEN 1 ELSE 0 END), 0) as attention_count')
            ->selectRaw('COALESCE(SUM(CASE WHEN stock_quantity = 0 THEN 1 ELSE 0 END), 0) as out_of_stock_count')
            ->first();

        $byCategory = Category::query()
            ->leftJoin('products', 'products.category_id', '=', 'categories.id')
            ->groupBy('categories.id', 'categories.category_name')
            ->select('categories.id', 'categories.category_name')
            ->selectRaw('COUNT(products.id) as product_count')
            ->selectRaw('COALESCE(SUM(products.stock_quantity), 0) as units_sum')
            ->selectRaw('COALESCE(SUM(products.stock_quantity * products.unit_price), 0) as value_sum')
            ->orderBy('categories.category_name')
            ->get();

        $topByValue = Product::query()
            ->with('category')
            ->where('stock_quantity', '>', 0)
            ->orderByDesc(DB::raw('(unit_price * stock_quantity)'))
            ->limit(10)
            ->get();

        return view('reports', [
            'totals' => $totals,
            'byCategory' => $byCategory,
            'topByValue' => $topByValue,
        ]);
    }
}
