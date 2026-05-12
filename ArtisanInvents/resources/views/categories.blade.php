@extends('layouts.app', ['title' => 'Categories - ArtisanGroup'])

@section('content')
    <style>
        .categories-add-form {
            display: grid;
            gap: 12px;
            align-items: end;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.6fr) auto;
        }
        .categories-add-form label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            color: var(--text);
            min-width: 0;
        }
        .categories-add-form .form-input { margin-top: 6px; }
        .categories-add-form .btn-primary { white-space: nowrap; align-self: end; height: fit-content; }
        @media (max-width: 720px) {
            .categories-add-form { grid-template-columns: 1fr; }
            .categories-add-form .btn-primary { justify-self: start; }
        }
        .table-categories { table-layout: fixed; width: 100%; }
        .table-categories th,
        .table-categories td {
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: anywhere;
        }
        .table-categories th:nth-child(1),
        .table-categories td:nth-child(1) { width: 22%; }
        .table-categories th:nth-child(2),
        .table-categories td:nth-child(2) { width: 48%; }
        .table-categories th:nth-child(3),
        .table-categories td:nth-child(3) { width: 10%; white-space: nowrap; }
        .table-categories th:nth-child(4),
        .table-categories td:nth-child(4) { width: 20%; white-space: nowrap; }
        .table-categories td:nth-child(4) { vertical-align: middle; }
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
        @keyframes categoryDialogIn {
            from {
                opacity: 0;
                transform: translate(-50%, -48%) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }
        @keyframes categoryDialogBackdropIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        dialog.category-edit-dialog {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 0;
            max-width: 440px;
            width: calc(100vw - 32px);
            max-height: min(90vh, 520px);
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
        }
        dialog.category-edit-dialog[open] {
            animation: categoryDialogIn 0.28s ease-out forwards;
        }
        dialog.category-edit-dialog .dialog-inner {
            padding: 18px;
            max-height: min(90vh, 520px);
            overflow-y: auto;
        }
        dialog.category-edit-dialog .dialog-inner h3 { margin: 0 0 14px; font-size: 18px; }
        dialog.category-edit-dialog::backdrop {
            background: rgba(15, 23, 42, 0.4);
            animation: categoryDialogBackdropIn 0.22s ease-out forwards;
        }
        .dialog-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 16px; flex-wrap: wrap; }
    </style>
    <div class="headline">
        <div>
            <h1>Categories</h1>
            <p>Add, edit, and remove product categories.</p>
        </div>
    </div>

    <article class="card">
        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom: 14px;">
                {{ $errors->first() }}
            </div>
        @endif

        <h3 style="margin:0 0 10px;">Add Category</h3>
        <form class="categories-add-form" method="POST" action="{{ route('categories.store') }}">
            @csrf
            <input type="hidden" name="form_context" value="create">
            <label>Category Name
                <input class="form-input" name="category_name" value="{{ old('form_context') === 'create' ? old('category_name') : '' }}" required autocomplete="off">
            </label>
            <label>Description
                <input class="form-input" name="description" value="{{ old('form_context') === 'create' ? old('description') : '' }}" placeholder="Optional" autocomplete="off">
            </label>
            <button type="submit" class="btn-primary">Add</button>
        </form>

        <hr style="border:none;border-top:1px solid var(--line);margin:16px 0;">
        <table class="table table-categories">
            <thead>
                <tr><th>Category</th><th>Description</th><th>Products</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->category_name }}</td>
                        <td>{{ $category->description ?: '—' }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td>
                            <details class="actions-popover">
                                <summary class="btn-secondary">Actions</summary>
                                <div class="actions-menu">
                                    <button type="button" class="open-edit" data-dialog="edit-category-{{ $category->id }}">Edit</button>
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="danger">Delete</button>
                                    </form>
                                </div>
                            </details>
                            <dialog id="edit-category-{{ $category->id }}" class="category-edit-dialog">
                                <div class="dialog-inner">
                                    <h3>Edit category</h3>
                                    <form method="POST" action="{{ route('categories.update', $category) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="form_context" value="update">
                                        <input type="hidden" name="editing_category_id" value="{{ $category->id }}">
                                        <label style="display:block;margin-bottom:10px;font-weight:600;">Category name
                                            <input class="form-input" name="category_name" value="{{ old('form_context') === 'update' && (int) old('editing_category_id') === $category->id ? old('category_name') : $category->category_name }}" required>
                                        </label>
                                        <label style="display:block;margin-bottom:10px;font-weight:600;">Description
                                            <input class="form-input" name="description" value="{{ old('form_context') === 'update' && (int) old('editing_category_id') === $category->id ? old('description') : $category->description }}" placeholder="Optional">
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
                    <tr><td colspan="4">No categories found.</td></tr>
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
        @if (old('form_context') === 'update' && old('editing_category_id'))
            (function () {
                var dlg = document.getElementById('edit-category-{{ (int) old('editing_category_id') }}');
                if (dlg && typeof dlg.showModal === 'function') {
                    dlg.showModal();
                }
            })();
        @endif
    </script>
@endsection
