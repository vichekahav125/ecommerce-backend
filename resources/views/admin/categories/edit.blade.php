@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('breadcrumbs')
    <i class="fa-solid fa-house" style="margin-right:8px;"></i>
    <span>/</span>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span>/</span>
    <a href="{{ route('admin.categories.index') }}">Categories</a>
    <span>/</span>
    <span>Edit</span>
@endsection

@section('content')
<div class="max-w-3xl">
    <div class="rounded-2xl border border-slate-700/40 bg-slate-800/60 p-6">
        <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm text-slate-300 mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded-xl border border-slate-600 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400" />
                @error('name')<div class="mt-1 text-xs text-rose-400">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="w-full rounded-xl border border-slate-600 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400" />
                @error('slug')<div class="mt-1 text-xs text-rose-400">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1">Description</label>
                <textarea name="description" rows="4" class="w-full rounded-xl border border-slate-600 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400">{{ old('description', $category->description) }}</textarea>
                @error('description')<div class="mt-1 text-xs text-rose-400">{{ $message }}</div>@enderror
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">Update Category</button>
                <a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-slate-600 px-4 py-2 text-sm text-slate-200 hover:bg-slate-700/40">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
