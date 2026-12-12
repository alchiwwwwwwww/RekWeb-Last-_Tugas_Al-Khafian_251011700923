<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function products(): Response
    {
        $products = Product::orderBy('brand')->orderBy('name')->get();
        return Pdf::loadView('admin.reports.products', compact('products'))
            ->setPaper('a4', 'landscape')->download('laporan-katalog-kamera.pdf');
    }
}
