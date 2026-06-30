@extends('admin.layouts.app')

@section('title', 'Products')

@section('breadcrumbs')
    <i class="fa-solid fa-house" style="margin-right:8px;"></i>
    <span>/</span>
    <span>Products</span>
@endsection

@section('content')
    <div class="section-title">
        <div>
            <h2 style="margin:0; font-size:18px;">Products</h2>
            <div class="help">Search, paginate, and manage products.</div>
        </div>
        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; justify-content:flex-end;">
            <form method="GET" action="{{ route('admin.products.index') }}" style="display:flex; gap:10px; align-items:center;">
                <input name="q" placeholder="Search name/description" value="{{ $q }}" style="width: 260px;" />
                <select name="category_id" style="width: 180px;">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="status" style="width: 160px;">
                    <option value="" @if(($status ?? null) === '' || ($status ?? null) === null) selected @endif>All Status</option>
                    <option value="1" @if(($status ?? null) === '1' || ($status ?? null) === 1) selected @endif>Active</option>
                    <option value="0" @if(($status ?? null) === '0' || ($status ?? null) === 0) selected @endif>Inactive</option>
                </select>
                <button class="btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
            </form>
            <a class="btn primary" href="{{ route('admin.products.create') }}"><i class="fa-solid fa-plus"></i> Add Product</a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th style="width:240px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                {{ $product->id }}
                                @if (!empty($product->image))
                                    <div style="margin-top:6px;">
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="height:38px; border-radius:8px; border:1px solid var(--border);" />
                                    </div>
                                @endif
                            </td>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td style="color: var(--muted);">{{ optional($product->category)->name ?? '—' }}</td>
                            <td>${{ number_format((float) $product->price, 2) }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                @if (!empty($product->status))
                                    <span class="badge processing">Active</span>
                                @else
                                    <span class="badge cancelled">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                                    <a class="btn" href="{{ route('admin.products.edit', $product->id) }}"><i class="fa-solid fa-pen"></i> Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn danger" type="submit"><i class="fa-solid fa-trash"></i> Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="color: var(--muted); text-align:center;">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ ($products ?? collect())->links() }}
        </div>
    </div>
@endsection
