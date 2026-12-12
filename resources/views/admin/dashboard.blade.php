@extends('admin.layout')
@section('title', 'Ringkasan')
@section('content')
<h1 class="h3 fw-bold">Dashboard Halo Cam</h1><p class="text-secondary">Ringkasan pengelolaan toko kamera.</p>
<div class="row g-3 mb-4"><div class="col-sm-4"><div class="card p-3"><div class="text-secondary">Kamera</div><div class="display-6 fw-bold">{{ $productCount }}</div></div></div><div class="col-sm-4"><div class="card p-3"><div class="text-secondary">Artikel</div><div class="display-6 fw-bold">{{ $articleCount }}</div></div></div><div class="col-sm-4"><div class="card p-3"><div class="text-secondary">Foto Galeri</div><div class="display-6 fw-bold">{{ $galleryCount }}</div></div></div></div>
<div class="card p-3"><div class="d-flex justify-content-between align-items-center"><h2 class="h5">Kamera terbaru</h2><a class="btn btn-sm btn-dark" href="{{ route('admin.products.create') }}">Tambah kamera</a></div><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nama kamera</th><th>Merek</th><th>Harga</th><th>Stok</th></tr></thead><tbody>@forelse($recentProducts as $product)<tr><td>{{ $product->name }}</td><td>{{ $product->brand }}</td><td>Rp {{ number_format($product->price,0,',','.') }}</td><td>{{ $product->stock }}</td></tr>@empty<tr><td colspan="4">Belum ada produk. Mulai dengan menambahkan kamera.</td></tr>@endforelse</tbody></table></div></div>
@endsection
