@extends('layouts.app', ['title' => 'Reports - ArtisanGroup'])

@section('content')
    <div class="headline">
        <div>
            <h1>Reports</h1>
            <p>Live figures from your inventory database. Category and top-SKU views update when you change products or stock.</p>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
        <article class="card">
            <div style="color:var(--muted);font-size:14px;">Total inventory value</div>
            <div style="font-size:36px;font-weight:800;">@money($totals->inventory_value)</div>
            <div style="font-size:12px;color:var(--muted);margin-top:6px;">Sum of unit price × quantity</div>
        </article>
        <article class="card">
            <div style="color:var(--muted);font-size:14px;">Units on hand</div>
            <div style="font-size:36px;font-weight:800;">{{ number_format((int) $totals->units_sum) }}</div>
            <div style="font-size:12px;color:var(--muted);margin-top:6px;">Across {{ (int) $totals->product_count }} SKUs</div>
        </article>
        <article class="card">
            <div style="color:var(--muted);font-size:14px;">SKUs needing attention</div>
            <div style="font-size:36px;font-weight:800;">{{ (int) $totals->attention_count }}</div>
            <div style="font-size:12px;color:var(--muted);margin-top:6px;">Low or at threshold; {{ (int) $totals->out_of_stock_count }} out of stock</div>
        </article>
    </div>

    <article class="card">
        <h2 style="margin:0 0 10px;font-size:18px;">By category</h2>
        <p style="margin:0 0 12px;color:var(--muted);font-size:14px;">Product counts, units, and line value per category (includes categories with zero products).</p>
        <table class="table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Products</th>
                    <th>Units</th>
                    <th>Inventory value</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($byCategory as $row)
                    <tr>
                        <td>{{ $row->category_name }}</td>
                        <td>{{ (int) $row->product_count }}</td>
                        <td>{{ number_format((int) $row->units_sum) }}</td>
                        <td>@money($row->value_sum)</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No categories yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </article>

    <article class="card">
        <h2 style="margin:0 0 10px;font-size:18px;">Top SKUs by line value</h2>
        <p style="margin:0 0 12px;color:var(--muted);font-size:14px;">Highest unit price × current stock (excludes zero stock).</p>
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Line value</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($topByValue as $product)
                    @php $line = (float) $product->unit_price * (int) $product->stock_quantity; @endphp
                    <tr>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->category->category_name }}</td>
                        <td>{{ $product->stock_quantity }} {{ $product->unit }}</td>
                        <td>@money($line)</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No products yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </article>
@endsection
