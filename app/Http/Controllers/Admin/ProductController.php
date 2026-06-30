<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id', '');
        $status = $request->query('status', '');

        $query = Product::query()->with('category');

        if ($q !== '') {
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        if ($categoryId !== '' && is_numeric($categoryId)) {
            $query->where('category_id', (int) $categoryId);
        }

        if ($status !== '' && in_array($status, ['0', '1'], true)) {
            $query->where('status', (int) $status);
        }

        $products = $query->orderByDesc('id')->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json(['data' => $products]);
        }

        return view('admin.products.index', [
            'products' => $products,
            'q' => $q,
            'categoryId' => $categoryId,
            'status' => $status,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return $this->editOrCreate($request);
    }

    public function store(Request $request)
    {
        return $this->save($request, null);
    }

    public function edit(Request $request, $id)
    {
        return $this->editOrCreate($request, $id);
    }

    public function update(Request $request, $id)
    {
        return $this->save($request, $id);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $this->deleteImageIfExists($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    private function editOrCreate(Request $request, ?int $id = null)
    {
        $product = null;
        if ($id !== null) {
            $product = Product::with('category')->findOrFail($id);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'data' => $product,
                'categories' => Category::orderBy('name')->get(),
            ]);
        }

        return view('admin.products.form', [
            'mode' => $id === null ? 'create' : 'edit',
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    private function save(Request $request, ?int $id = null)
    {
        $isUpdate = $id !== null;
        $product = $isUpdate ? Product::findOrFail($id) : new Product();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:2048'],
            'gallery.*' => ['nullable', 'image', 'max:2048'],
        ]);

        $product->name = $validated['name'];
        $product->category_id = $validated['category_id'];
        $product->description = $validated['description'] ?? null;
        $product->price = $validated['price'];
        $product->stock = $validated['stock'];
        $product->status = (bool) ($validated['status'] ?? true);

        if ($request->hasFile('image')) {
            if ($isUpdate) {
                $this->deleteImageIfExists($product->image);
            }
            $product->image = $this->uploadImage($request->file('image'));
        }

        $product->save();

        if ($request->wantsJson()) {
            return response()->json(['data' => $product], $isUpdate ? 200 : 201);
        }

        return redirect()->route('admin.products.index')->with('success', $isUpdate ? 'Product updated.' : 'Product created.');
    }

    private function uploadImage($file): string
    {
        $directory = rtrim(public_path('uploads/products'), DIRECTORY_SEPARATOR);
        if (!is_dir($directory)) {
            @mkdir($directory, 0777, true);
        }

        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = $directory . DIRECTORY_SEPARATOR . $filename;

        if (class_exists(\Intervention\Image\ImageManagerStatic::class)) {
            $image = \Intervention\Image\ImageManagerStatic::make($file->getRealPath());
            $image->resize(1200, 1200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            $image->save($path);
        } else {
            move_uploaded_file($file->getRealPath(), $path);
        }

        return 'uploads/products/' . $filename;
    }

    private function deleteImageIfExists(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
