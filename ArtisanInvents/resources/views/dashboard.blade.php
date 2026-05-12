@extends('layouts.app', ['title' => 'Dashboard - ArtisanGroup'])

@section('content')
    <style>
        .dash-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
        .dash-grid { display: grid; grid-template-columns: 2.1fr 1fr; gap: 14px; }
        .dash-link { color: var(--blue); font-weight: 600; text-decoration: none; }
        .dash-link:hover { text-decoration: underline; }
        @media (max-width: 1000px) {
            .dash-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .dash-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 520px) {
            .dash-stats { grid-template-columns: 1fr; }
        }
    </style>
    <div class="headline">
        <div>
            <h1>Welcome back, {{ auth()->user()->full_name }}</h1>
            <p>Managing {{ ($settingsBusinessName ?? '') !== '' ? $settingsBusinessName : 'your inventory' }} • Today is {{ now()->format('F d, Y') }}</p>
        </div>
        <span class="badge">Inventory Operational</span>
    </div>

    <div class="dash-stats">
        <article class="card"><div style="font-size:14px;color:var(--muted);font-weight:600;text-transform:uppercase;">Total Products</div><div style="font-size:42px;font-weight:800;margin-top:6px;line-height:1;">{{ (int) $stats->total_products }}</div></article>
        <article class="card"><div style="font-size:14px;color:var(--muted);font-weight:600;text-transform:uppercase;">Items In Stock</div><div style="font-size:42px;font-weight:800;margin-top:6px;line-height:1;">{{ number_format((int) $stats->total_stock) }}</div></article>
        <article class="card"><div style="font-size:14px;color:var(--muted);font-weight:600;text-transform:uppercase;">Inventory Value</div><div style="font-size:42px;font-weight:800;margin-top:6px;line-height:1;">@money($stats->total_value)</div></article>
        <article class="card"><div style="font-size:14px;color:var(--danger);font-weight:600;text-transform:uppercase;">Low Stock Alerts</div><div style="font-size:42px;font-weight:800;color:var(--danger);margin-top:6px;line-height:1;">{{ (int) $stats->low_stock_count }}</div></article>
    </div>

    <div class="dash-grid">
        <article class="card">
            <h2 style="margin:0 0 8px 0;">Recent Products</h2>
            <p style="margin:0 0 10px;color:var(--muted);font-size:14px;">Latest updates — click a name to open it in Products.</p>
            <table class="table">
                <thead>
                    <tr><th>Product Name</th><th>Category</th><th>Stock</th><th>Status</th><th>Updated</th></tr>
                </thead>
                <tbody>
                    @forelse ($recentProducts as $product)
                        <tr>
                            <td>
                                <a class="dash-link" href="{{ route('products', ['q' => $product->product_name]) }}">{{ $product->product_name }}</a>
                            </td>
                            <td>{{ $product->category->category_name }}</td>
                            <td>{{ $product->stock_quantity }}</td>
                            <td>{{ $product->status }}</td>
                            <td>{{ $product->updated_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No products yet. Add categories, then products.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </article>

        <div style="display:grid; gap:14px;">
            <article class="card">
                <h2 style="margin:0 0 6px 0;">Needs attention</h2>
                <p style="margin:0 0 10px;color:var(--muted);font-size:14px;">Low or out of stock (same rules as Low Stock page).</p>
                @if ($attentionProducts->isEmpty())
                    <p style="margin:0;color:var(--muted);">Nothing to review right now.</p>
                @else
                    <table class="table">
                        <thead>
                            <tr><th>Product</th><th>Stock</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($attentionProducts as $product)
                                <tr>
                                    <td>
                                        <a class="dash-link" href="{{ route('products', ['q' => $product->product_name]) }}">{{ $product->product_name }}</a>
                                    </td>
                                    <td>{{ $product->stock_quantity }}</td>
                                    <td>{{ $product->status }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <a href="{{ route('low-stock') }}" class="btn-secondary" style="display:inline-block;margin-top:10px;text-decoration:none;text-align:center;">View all low stock</a>
                @endif
            </article>
            <article class="card">
                <div style="font-size:18px;font-weight:800;">At a glance</div>
                <div style="margin-top:10px;color:var(--muted);font-size:14px;line-height:1.5;">
                    Use the <strong>sidebar</strong> for all sections. Search targets <strong>Products</strong>. Change stock via <strong>Products → Actions → Edit</strong>.
                </div>
            </article>
        </div>
    </div>
@endsection
