@extends('layouts.app', ['title' => 'Low Stock - ArtisanGroup'])

@section('content')
    <div class="headline">
        <div>
            <h1>Low Stock Alerts</h1>
            <p>Products currently in Low Stock or Out of Stock status.</p>
        </div>
        <span class="badge">{{ $products->count() }} Active Alerts</span>
    </div>

    <article class="card">
        <table class="table">
            <thead>
                <tr><th>Product</th><th>Category</th><th>Current</th><th>Threshold</th><th>Unit</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->category->category_name }}</td>
                        <td>{{ $product->stock_quantity }}</td>
                        <td>{{ $product->low_stock_threshold }}</td>
                        <td>{{ $product->unit }}</td>
                        <td>{{ $product->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No low or out-of-stock products right now.</td></tr>
                @endforelse
            </tbody>
        </table>
    </article>
@endsection
