<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View { return view('admin.articles.index', ['articles' => Article::latest()->paginate(10)]); }
    public function create(): View { return view('admin.articles.form', ['article' => new Article]); }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(true));
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        if ($request->hasFile('image')) { $data['image'] = $request->file('image')->store('articles', 'public'); }
        Article::create($data);
        return to_route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }
    public function edit(Article $article): View { return view('admin.articles.form', compact('article')); }
    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $request->validate($this->rules(false));
        if ($request->hasFile('image')) {
            if ($article->image) { Storage::disk('public')->delete($article->image); }
            $data['image'] = $request->file('image')->store('articles', 'public');
        }
        if ($article->title !== $data['title']) {
            $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        }
        $article->update($data);
        return to_route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }
    public function destroy(Article $article): RedirectResponse
    {
        if ($article->image) { Storage::disk('public')->delete($article->image); }
        $article->delete();
        return to_route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }
    private function rules(bool $required): array
    {
        return ['title' => ['required', 'string', 'max:180'], 'excerpt' => ['required', 'string', 'max:500'], 'body' => ['required', 'string', 'max:20000'], 'published_at' => ['nullable', 'date'], 'image' => [$required ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']];
    }
}
