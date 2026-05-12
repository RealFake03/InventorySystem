<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);

        $products = Product::query()
            ->with('category')
            ->when($q !== '', function ($query) use ($escaped): void {
                $like = '%'.$escaped.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('product_name', 'like', $like)
                        ->orWhere('unit', 'like', $like)
                        ->orWhereHas('category', function ($cat) use ($like): void {
                            $cat->where('category_name', 'like', $like);
                        });
                });
            })
            ->latest()
            ->get();

        return view('products', [
            'products' => $products,
            'categories' => Category::orderBy('category_name')->get(),
            'searchQuery' => $q,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (Category::query()->doesntExist()) {
            return back()->with('error', 'Create at least one category before adding products.');
        }

        $validated = $this->validateProduct($request);

        Product::create($validated);

        return back()->with('success', 'Product created successfully.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);
        $product->update($validated);

        return back()->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }

    public function lowStock(): View
    {
        return view('low-stock', [
            'products' => Product::with('category')->lowOrOut()->orderBy('stock_quantity')->get(),
        ]);
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'product_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'product_name')
                    ->where(fn ($query) => $query->where('category_id', (int) $request->input('category_id')))
                    ->ignore($product?->id),
            ],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'unit' => ['required', 'string', 'max:30'],
            'unit_price' => ['required', 'numeric', 'gt:0'],
            'stock_quantity' => ['required', 'integer', 'gte:0'],
            'low_stock_threshold' => ['required', 'integer', 'gt:0'],
        ]);
    }
}
