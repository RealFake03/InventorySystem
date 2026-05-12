@extends('layouts.app', ['title' => 'Products - ArtisanGroup'])

@section('content')
    <style>
        .actions-popover { position: relative; display: inline-block; }
        .actions-popover > summary {
            list-style: none;
            cursor: pointer;
            user-select: none;
        }
        .actions-popover > summary::-webkit-details-marker { display: none; }
        .actions-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 6px);
            min-width: 160px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
            padding: 6px;
            z-index: 20;
            display: grid;
            gap: 4px;
        }
        .actions-menu button,
        .actions-menu form button {
            width: 100%;
            text-align: left;
            border: none;
            background: transparent;
            padding: 8px 10px;
            border-radius: 8px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
        }
        .actions-menu button:hover,
        .actions-menu form button:hover { background: #f1f5f9; }
        .actions-menu .danger { color: var(--danger); }
        @keyframes productDialogIn {
            from {
                opacity: 0;
                transform: translate(-50%, -48%) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }
        @keyframes productDialogBackdropIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        dialog.product-edit-dialog {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 0;
            max-width: 480px;
            width: calc(100vw - 32px);
            max-height: min(90vh, 640px);
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
        }
        dialog.product-edit-dialog[open] {
            animation: productDialogIn 0.28s ease-out forwards;
        }
        dialog.product-edit-dialog .dialog-inner {
            padding: 18px;
            max-height: min(90vh, 640px);
            overflow-y: auto;
        }
        dialog.product-edit-dialog .dialog-inner h3 { margin: 0 0 14px; font-size: 18px; }
        dialog.product-edit-dialog::backdrop {
            background: rgba(15, 23, 42, 0.4);
            animation: productDialogBackdropIn 0.22s ease-out forwards;
        }
        .dialog-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 16px; }
    </style>
    <div class="headline">
        <div>
            <h1>Products</h1>
            <p>Manage your inventory catalog and status. Change quantities in <strong>Actions → Edit</strong> on each row.</p>
        </div>
    </div>

    @if (! empty($searchQuery))
        <div class="card" style="padding:12px 14px;">
            Showing matches for <strong>{{ $searchQuery }}</strong>.
            <a href="{{ route('products') }}" style="margin-left:8px;color:var(--blue);font-weight:600;">Clear filter</a>
        </div>
    @endif

    @if ($categories->isEmpty())
        <div class="alert alert-error" style="margin-bottom:0;">
            Add at least one <strong>category</strong> before you can create products.
            <a href="{{ route('categories') }}" style="margin-left:8px;color:var(--blue);font-weight:700;">Go to Categories</a>
        </div>
    @endif

    <article class="card">
        <h3 style="margin:0 0 10px;">Add Product</h3>
        <form method="POST" action="{{ route('products.store') }}" style="display:grid;grid-template-columns:1.3fr 1fr .8fr .8fr .8fr .8fr auto;gap:8px;align-items:end;">
            @csrf
            <label>Product Name<input class="form-input" name="product_name" value="{{ old('product_name') }}" required @disabled($categories->isEmpty())></label>
            <label>Category
                <select class="form-input" name="category_id" required @disabled($categories->isEmpty())>
                    <option value="">Select</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->category_name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Unit<input class="form-input" name="unit" value="{{ old('unit') }}" placeholder="pcs" required @disabled($categories->isEmpty())></label>
            <label>Price<input class="form-input" name="unit_price" type="number" step="0.01" min="0.01" value="{{ old('unit_price') }}" required @disabled($categories->isEmpty())></label>
            <label>Initial Stock<input class="form-input" name="stock_quantity" type="number" min="0" value="{{ old('stock_quantity', 0) }}" required @disabled($categories->isEmpty())></label>
            <label>Low Threshold<input class="form-input" name="low_stock_threshold" type="number" min="1" value="{{ old('low_stock_threshold', $settingsDefaultLowStock ?? 5) }}" required @disabled($categories->isEmpty())></label>
            <button class="btn-primary" type="submit" @disabled($categories->isEmpty())>Add</button>
        </form>
        @if ($errors->any())
            <div style="color:var(--danger);margin-top:8px;">{{ $errors->first() }}</div>
        @endif

        <hr style="border:none;border-top:1px solid var(--line);margin:16px 0;">
        <table class="table">
            <thead>
                <tr><th>Product Name</th><th>Category</th><th>Unit</th><th>Price</th><th>Stock</th><th>Threshold</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->category->category_name }}</td>
                        <td>{{ $product->unit }}</td>
                        <td>@money($product->unit_price)</td>
                        <td>{{ $product->stock_quantity }}</td>
                        <td>{{ $product->low_stock_threshold }}</td>
                        <td>{{ $product->status }}</td>
                        <td>
                            <details class="actions-popover">
                                <summary class="btn-secondary">Actions</summary>
                                <div class="actions-menu">
                                    <button type="button" class="open-edit" data-dialog="edit-product-{{ $product->id }}">Edit</button>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="danger">Delete</button>
                                    </form>
                                </div>
                            </details>
                            <dialog id="edit-product-{{ $product->id }}" class="product-edit-dialog">
                                <div class="dialog-inner">
                                    <h3>Edit product</h3>
                                    <form method="POST" action="{{ route('products.update', $product) }}">
                                        @csrf
                                        @method('PUT')
                                        <label style="display:block;margin-bottom:10px;font-weight:600;">Product name
                                            <input class="form-input" name="product_name" value="{{ $product->product_name }}" required>
                                        </label>
                                        <label style="display:block;margin-bottom:10px;font-weight:600;">Category
                                            <select class="form-input" name="category_id" required>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}" @selected($product->category_id == $category->id)>{{ $category->category_name }}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                        <label style="display:block;margin-bottom:10px;font-weight:600;">Unit
                                            <input class="form-input" name="unit" value="{{ $product->unit }}" required>
                                        </label>
                                        <label style="display:block;margin-bottom:10px;font-weight:600;">Price
                                            <input class="form-input" type="number" step="0.01" min="0.01" name="unit_price" value="{{ $product->unit_price }}" required>
                                        </label>
                                        <label style="display:block;margin-bottom:10px;font-weight:600;">Stock
                                            <input class="form-input" type="number" min="0" name="stock_quantity" value="{{ $product->stock_quantity }}" required>
                                        </label>
                                        <label style="display:block;margin-bottom:10px;font-weight:600;">Low threshold
                                            <input class="form-input" type="number" min="1" name="low_stock_threshold" value="{{ $product->low_stock_threshold }}" required>
                                        </label>
                                        <div class="dialog-actions">
                                            <button type="button" class="btn-secondary close-dialog">Cancel</button>
                                            <button type="submit" class="btn-primary">Save changes</button>
                                        </div>
                                    </form>
                                </div>
                            </dialog>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </article>
    <script>
        document.querySelectorAll('.open-edit').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = btn.getAttribute('data-dialog');
                var dlg = document.getElementById(id);
                if (dlg && typeof dlg.showModal === 'function') {
                    dlg.showModal();
                }
                var det = btn.closest('details');
                if (det) {
                    det.removeAttribute('open');
                }
            });
        });
        document.querySelectorAll('.close-dialog').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var dlg = btn.closest('dialog');
                if (dlg) {
                    dlg.close();
                }
            });
        });
    </script>
@endsection
