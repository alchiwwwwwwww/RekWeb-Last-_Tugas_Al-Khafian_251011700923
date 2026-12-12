<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('halo.home', [
            'profile' => CompanyProfile::first(),
            'student' => ['name' => 'Al Khafian', 'nim' => '251011700923'],
            'products' => Product::orderByDesc('featured')->latest()->take(6)->get(),
            'articles' => Article::whereNotNull('published_at')->latest('published_at')->take(3)->get(),
        ]);
    }

    public function products(): View
    {
        return view('halo.products', ['profile' => CompanyProfile::first(), 'products' => Product::latest()->paginate(12)]);
    }

    public function product(Product $product): View
    {
        return view('halo.product', ['profile' => CompanyProfile::first(), 'product' => $product]);
    }

    public function articles(): View
    {
        return view('halo.articles', ['profile' => CompanyProfile::first(), 'articles' => Article::whereNotNull('published_at')->latest('published_at')->paginate(9)]);
    }

    public function article(Article $article): View
    {
        abort_unless($article->published_at, 404);

        return view('halo.article', ['profile' => CompanyProfile::first(), 'article' => $article]);
    }

    public function gallery(): View
    {
        return view('halo.gallery', ['profile' => CompanyProfile::first(), 'galleries' => Gallery::latest()->paginate(12)]);
    }
}
