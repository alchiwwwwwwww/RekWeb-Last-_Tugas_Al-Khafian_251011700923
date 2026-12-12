<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', ['productCount' => Product::count(), 'articleCount' => Article::count(), 'galleryCount' => Gallery::count(), 'recentProducts' => Product::latest()->take(5)->get()]);
    }
    public function index(): View { return view('admin.products.index', ['products' => Product::latest()->paginate(10)]); }
    public function create(): View { return view('admin.products.form', ['product' => new Product]); }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(true));
        $data['featured'] = $request->boolean('featured');
        if ($request->hasFile('image')) { $data['image'] = $request->file('image')->store('products', 'public'); }
        Product::create($data);
        return to_route('admin.products.index')->with('success', 'Kamera berhasil ditambahkan.');
    }
    public function edit(Product $product): View { return view('admin.products.form', compact('product')); }
    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate($this->rules(false));
        $data['featured'] = $request->boolean('featured');
        if ($request->hasFile('image')) {
            if ($product->image) { Storage::disk('public')->delete($product->image); }
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);
        return to_route('admin.products.index')->with('success', 'Data kamera berhasil diperbarui.');
    }
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image) { Storage::disk('public')->delete($product->image); }
        $product->delete();
        return to_route('admin.products.index')->with('success', 'Kamera berhasil dihapus.');
    }
    private function rules(bool $imageRequired): array
    {
        return ['name' => ['required', 'string', 'max:150'], 'brand' => ['required', 'string', 'max:100'], 'category' => ['required', 'string', 'max:100'], 'price' => ['required', 'integer', 'min:0'], 'stock' => ['required', 'integer', 'min:0'], 'resolution' => ['required', 'string', 'max:100'], 'sensor' => ['required', 'string', 'max:150'], 'lens' => ['required', 'string', 'max:150'], 'video' => ['required', 'string', 'max:150'], 'connectivity' => ['nullable', 'string', 'max:150'], 'description' => ['required', 'string', 'max:5000'], 'featured' => ['nullable', 'boolean'], 'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']];
    }
}
