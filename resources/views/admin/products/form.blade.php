@extends('admin.layouts.app')

@section('title', $mode === 'create' ? 'Create Product' : 'Edit Product')

@section('breadcrumbs')
    <i class="fa-solid fa-house" style="margin-right:8px;"></i>
    <span>/</span>
    <span>Products</span>
    <span>/</span>
    <span>{{ $mode === 'create' ? 'Create' : 'Edit' }}</span>
@endsection

@section('content')
    <div class="card">
        <div class="section-title">
            <div>
                <h2 style="margin:0; font-size:18px;">{{ $mode === 'create' ? 'Create Product' : 'Edit Product' }}</h2>
                <div class="help">Validation applied server-side. Image optional.</div>
            </div>
        </div>

        @if ($mode === 'create')
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @else
            <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
                @method('PUT')
        @endif

        @csrf
            <div class="row">
                <div class="col-6">
                    <label for="name">Name *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" required />
                    @error('name')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="col-6">
                    <label for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select category</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description', $product->description ?? '') }}</textarea>
                    @error('description')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="col-3">
                    <label for="price">Price *</label>
                    <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $product->price ?? '') }}" required />
                    @error('price')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="col-3">
                    <label for="stock">Stock *</label>
                    <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock ?? '') }}" required />
                    @error('stock')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="col-6">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="1" {{ old('status', $product->status ?? true) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $product->status ?? true) === false || old('status', $product->status ?? true) == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="col-{{ $mode === 'create' ? '12' : '6' }}">
                    <label for="image">{{ $mode === 'create' ? 'Product Image' : 'Replace Image (leave empty to keep current)' }}</label>
                    <input id="image" name="image" type="file" accept="image/*" />
                    @error('image')<div class="error">{{ $message }}</div>@enderror
                    @if (!empty($product->image ?? '') && preg_match('#^uploads/#', $product->image))
                        <div style="margin-top:8px;">
                            <img src="{{ asset($product->image) }}" alt="Current image" style="height:80px; border-radius:10px; border:1px solid var(--border);" />
                        </div>
                    @endif
                </div>

                @if ($mode === 'edit')
                    <div class="col-6">
                        <label>Gallery (upload multiple; optional)</label>
                        <input name="gallery[]" type="file" accept="image/*" multiple />
                        <div class="help">All images will be saved under storage for this product.</div>
                    </div>
                @endif

                <div class="col-12" style="display:flex; gap:10px; justify-content:flex-end; flex-wrap:wrap;">
                    <a class="btn" href="{{ route('admin.products.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                    <button class="btn primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                </div>
            </div>
        </form>
    </div>
@endsection
