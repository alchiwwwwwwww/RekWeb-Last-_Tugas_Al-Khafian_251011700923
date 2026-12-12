@extends('layouts.halo')
@section('title',$product->name)
@section('content')
<section class="container py-4 py-lg-5">
    <a class="btn btn-light mb-4" href="{{ route('products.index') }}">← Kembali ke katalog</a>
    <div class="row g-4 g-xl-5 align-items-start">
        <div class="col-lg-6">
            <div class="p-2 rounded-4" style="background:#eef2ef">
                <img class="detail-image" src="{{ $product->image_url }}" alt="Ilustrasi kamera {{ $product->name }}" onerror="this.onerror=null;this.src='{{ asset('images/camera-mirrorless.svg') }}';">
            </div>
            <p class="small text-secondary mt-2 mb-0">Ilustrasi jenis kamera. Foto produk asli dapat ditambahkan dari dashboard.</p>
        </div>
        <div class="col-lg-6 pt-lg-2">
            <div class="eyebrow">{{ $product->brand }} · {{ $product->category }}</div>
            <h1 class="display-6 fw-bold mt-2">{{ $product->name }}</h1>
            <div class="price fs-3">Rp {{ number_format($product->price,0,',','.') }}</div>
            <p class="text-secondary mt-3">{{ $product->description }}</p>
            <div class="card p-3 p-md-4 mt-4">
                <h2 class="h5 fw-bold">Spesifikasi utama</h2>
                <dl class="row spec mb-0">
                    <dt class="col-4">Resolusi</dt><dd class="col-8">{{ $product->resolution }}</dd>
                    <dt class="col-4">Sensor</dt><dd class="col-8">{{ $product->sensor }}</dd>
                    <dt class="col-4">Lensa</dt><dd class="col-8">{{ $product->lens }}</dd>
                    <dt class="col-4">Video</dt><dd class="col-8">{{ $product->video }}</dd>
                    <dt class="col-4">Koneksi</dt><dd class="col-8">{{ $product->connectivity ?: '—' }}</dd>
                    <dt class="col-4">Ketersediaan</dt><dd class="col-8">{{ $product->stock > 0 ? 'Tersedia' : 'Hubungi toko' }}</dd>
                </dl>
            </div>
            @if($profile?->phone)
                <a class="btn btn-gold btn-lg mt-4" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D/','',$profile->phone) }}?text={{ urlencode('Halo Halo Cam, saya tertarik dengan '.$product->name) }}">Tanya stok via WhatsApp <span aria-hidden="true">↗</span></a>
            @endif
        </div>
    </div>
</section>
@endsection
