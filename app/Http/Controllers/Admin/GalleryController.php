<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View { return view('admin.galleries.index', ['galleries' => Gallery::latest()->paginate(12)]); }
    public function create(): View { return view('admin.galleries.form', ['gallery' => new Gallery]); }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(true));
        $data['image'] = $request->file('image')->store('gallery', 'public');
        Gallery::create($data);
        return to_route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }
    public function edit(Gallery $gallery): View { return view('admin.galleries.form', compact('gallery')); }
    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validate($this->rules(false));
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($gallery->image);
            $data['image'] = $request->file('image')->store('gallery', 'public');
        }
        $gallery->update($data);
        return to_route('admin.galleries.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }
    public function destroy(Gallery $gallery): RedirectResponse
    {
        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();
        return to_route('admin.galleries.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
    private function rules(bool $required): array
    {
        return ['title' => ['required', 'string', 'max:150'], 'caption' => ['nullable', 'string', 'max:500'], 'image' => [$required ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']];
    }
}
