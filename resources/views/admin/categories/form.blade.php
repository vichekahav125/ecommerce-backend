@extends('admin.layouts.app')

@section('title', $mode === 'create' ? 'Create Category' : 'Edit Category')

@section('breadcrumbs')
    <i class="fa-solid fa-house" style="margin-right:8px;"></i>
    <span>/</span>
    <span>Categories</span>
    <span>/</span>
    <span>{{ $mode === 'create' ? 'Create' : 'Edit' }}</span>
@endsection

@section('content')
    <div class="card">
        <div class="section-title">
            <div>
                <h2 style="margin:0; font-size:18px;">{{ $mode === 'create' ? 'Create Category' : 'Edit Category' }}</h2>
                <div class="help">Validation applied server-side.</div>
            </div>
        </div>

        @if ($mode === 'create')
            <form method="POST" action="{{ route('admin.categories.store') }}">
        @else
            <form method="POST" action="{{ route('admin.categories.update', $category->id) }}">
                @method('PUT')
        @endif

        @csrf
            <div class="row">
                <div class="col-6">
                    <label for="name">Name *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" required />
                    @error('name')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="col-6">
                    <label for="slug">Slug</label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug ?? '') }}" />
                    @error('slug')<div class="error">{{ $message }}</div>@enderror
                    <div class="help">If empty, a slug will be generated from name.</div>
                </div>

                <div class="col-12">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description', $category->description ?? '') }}</textarea>
                    @error('description')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="col-6">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="1" {{ (old('status', $category->status ?? true) ? 'selected' : '') }}>Active</option>
                        <option value="0" {{ (old('status', $category->status ?? true) === false ? 'selected' : '') }}>Inactive</option>
                    </select>
                    @error('status')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="col-6" style="display:flex; align-items:flex-end;">
                    <div style="width:100%; display:flex; gap:10px; justify-content:flex-end; flex-wrap:wrap;">
                        <a class="btn" href="{{ route('admin.categories.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        <button class="btn primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

