<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /* Blade pages */

    public function indexBlade(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $query = Category::query();

        if ($q !== '') {
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%");
            });
        }

        if ($status !== '' && in_array($status, ['0', '1'], true)) {
            $query->where('status', (int) $status);
        }

        $categories = $query->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.categories.index', [
            'categories' => $categories,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function createBlade()
    {
        return view('admin.categories.form', [
            'mode' => 'create',
            'category' => null,
        ]);
    }

    public function storeBlade(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);

        Category::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'status' => (bool) ($validated['status'] ?? true),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function editBlade($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categories.form', [
            'mode' => 'edit',
            'category' => $category,
        ]);
    }

    public function updateBlade(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ]);

        if (isset($validated['name'])) {
            $category->name = $validated['name'];
            $category->slug = array_key_exists('slug', $validated) ? ($validated['slug'] ?? Str::slug($validated['name'])) : $category->slug;
        } elseif (array_key_exists('slug', $validated)) {
            $category->slug = $validated['slug'] ?? $category->slug;
        }

        if (array_key_exists('description', $validated)) {
            $category->description = $validated['description'];
        }

        if (array_key_exists('status', $validated)) {
            $category->status = (bool) $validated['status'];
        }

        $category->save();

        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroyBlade($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }

    /* API endpoints */

    public function index(Request $request)
    {
        $categories = Category::orderByDesc('id')->get();

        return response()->json(['data' => $categories]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? true,
        ]);

        return response()->json(['data' => $category], 201);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ]);

        if (isset($validated['name'])) {
            $category->name = $validated['name'];
        }
        if (array_key_exists('slug', $validated)) {
            $category->slug = $validated['slug'] ?? Str::slug($validated['name'] ?? $category->name);
        }
        if (array_key_exists('description', $validated)) {
            $category->description = $validated['description'];
        }
        if (array_key_exists('status', $validated)) {
            $category->status = (bool) $validated['status'];
        }

        $category->save();

        return response()->json(['data' => $category]);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json(['message' => 'Category deleted']);
    }
}
