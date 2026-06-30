@extends('admin.layouts.app')

@section('title', 'Categories')

@section('breadcrumbs')
    <i class="fa-solid fa-house" style="margin-right:8px;"></i>
    <span>/</span>
    <span>Categories</span>
@endsection

@section('content')
    <div class="section-title">
        <div>
            <h2 style="margin:0; font-size:18px;">Categories</h2>
            <div class="help">Search, paginate, and manage categories.</div>
        </div>
        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; justify-content:flex-end;">
            <form method="GET" action="{{ route('admin.categories.index') }}" style="display:flex; gap:10px; align-items:center;">
                <input name="q" placeholder="Search name/slug" value="{{ $q }}" style="width: 260px;" />
                <select name="status" style="width: 170px;">
                    <option value="" {{ $status === null || $status === '' ? 'selected' : '' }}>All Status</option>
                    <option value="1" {{ $status === '1' || $status === 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $status === '0' || $status === 0 ? 'selected' : '' }}>Inactive</option>
                </select>
                <button class="btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
            </form>
            <a class="btn primary" href="{{ route('admin.categories.create') }}"><i class="fa-solid fa-plus"></i> Add Category</a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th style="width:160px;">Status</th>
                        <th style="width:220px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $cat)
                        <tr>
                            <td>{{ $cat->id }}</td>
                            <td><strong>{{ $cat->name }}</strong></td>
                            <td>{{ $cat->slug }}</td>
                            <td style="color: var(--muted); max-width:360px;">{{ $cat->description }}</td>
                            <td>
                                @if ($cat->status)
                                    <span class="badge processing">Active</span>
                                @else
                                    <span class="badge cancelled">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                    <a class="btn" href="{{ route('admin.categories.edit', $cat->id) }}"><i class="fa-solid fa-pen"></i> Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $cat->id) }}" onsubmit="return confirm('Delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn danger" type="submit"><i class="fa-solid fa-trash"></i> Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="color: var(--muted); text-align:center;">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{-- Laravel paginator rendering wrapper --}}
            {{ $categories->links() }}
        </div>
    </div>
@endsection

