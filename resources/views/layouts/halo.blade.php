<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Toko Kamera') | {{ $profile?->name ?? 'Halo Cam' }}</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        :root { --navy:#102c3b; --gold:#ffd166; --teal:#17647a; --ease:cubic-bezier(.2,.75,.25,1); }
        body { color:#132d38; font-family:"Segoe UI",system-ui,-apple-system,sans-serif; line-height:1.65; text-rendering:optimizeLegibility; }
        .text-secondary { color:#536a74!important; }
        .navbar,.hero { background:var(--navy); }
        .brand { color:var(--gold); font-weight:900; letter-spacing:.04em; }
        .nav-link { color:#e9f3f6; border-radius:999px; padding:.55rem .9rem!important; transition:color .2s var(--ease),background .2s var(--ease); }
        .navbar-dark .navbar-nav .nav-link { color:#f3f8fa; font-weight:650; }
        .navbar-dark .navbar-nav .nav-link:hover,.navbar-dark .navbar-nav .nav-link:focus-visible { color:var(--gold); background:#ffffff12; }
        .nav-link:hover,.nav-link:focus-visible { color:var(--gold); background:#ffffff12; }
        .navbar-toggler { border-radius:.8rem; transition:background-color .2s var(--ease),transform .2s var(--ease); }
        .navbar-toggler:hover { background:#ffffff18; transform:translateY(-1px); }
        .hero { color:white; }
        .eyebrow { color:#795000; letter-spacing:.12em; text-transform:uppercase; font-size:.8rem; font-weight:750; }
        .hero .eyebrow { color:var(--gold); }
        .product-img { width:100%; height:230px; object-fit:cover; background:#e8eef0; }
        .product-card { overflow:hidden; border:1px solid #e9eef0; border-radius:1.15rem; box-shadow:0 8px 28px #102c3b12; transition:transform .28s var(--ease),box-shadow .28s var(--ease); }
        .product-card:hover { transform:translateY(-5px); box-shadow:0 18px 38px #102c3b20; }
        .product-card .product-img { transition:transform .45s var(--ease); }
        .product-card:hover .product-img { transform:scale(1.035); }
        .gallery-card { border-radius:1.1rem; box-shadow:0 8px 28px #102c3b12; transition:transform .28s var(--ease),box-shadow .28s var(--ease); }
        .gallery-card:hover { transform:translateY(-4px); box-shadow:0 18px 38px #102c3b20; }
        .gallery-card img { display:block; width:100%; height:250px; object-fit:cover; transition:transform .45s var(--ease); }
        .gallery-card:hover img { transform:scale(1.035); }
        .card { border:0; box-shadow:0 8px 28px #102c3b12; }
        .price { color:#874900; font-weight:800; }
        .footer { background:var(--navy); color:#dbe7eb; }
        .footer a { color:#ffe08a!important; font-weight:650; text-decoration:none; }
        .footer a:hover { color:#fff!important; text-decoration:underline; }
        .btn { border-radius:999px; font-weight:700; padding:.62rem 1.15rem; transition:transform .2s var(--ease),box-shadow .2s var(--ease),background-color .2s var(--ease),color .2s var(--ease),border-color .2s var(--ease); }
        .btn:hover { transform:translateY(-2px); box-shadow:0 8px 18px #102c3b22; }
        .btn:active { transform:translateY(0) scale(.98); }
        .btn:focus-visible,a:focus-visible,button:focus-visible { outline:3px solid #e9b849; outline-offset:3px; }
        .btn-dark { background:var(--navy); border-color:var(--navy); }
        .btn-dark:hover { background:#214c60; border-color:#214c60; }
        .btn-outline-primary { color:var(--teal); border-color:#a9c5cb; }
        .btn-outline-primary:hover { color:white; background:var(--teal); border-color:var(--teal); }
        .btn-gold { background:linear-gradient(135deg,#ffe08a,#ffd166); border:1px solid #efbd4f; color:#102c3b; font-weight:800; }
        .btn-gold:hover { background:linear-gradient(135deg,#ffd166,#f4b942); color:#102c3b; }
        a:not(.btn):not(.navbar-brand):not(.text-reset):not(.nav-link) { color:var(--teal); text-decoration:none; transition:color .2s var(--ease); }
        a:not(.btn):not(.navbar-brand):not(.text-reset):not(.nav-link):hover { color:#874900; }
        .spec dt { color:#687d86; }
        .spec dd { font-weight:600; }
        .page-link { border:0; border-radius:999px!important; margin:0 .12rem; color:var(--teal); transition:background-color .2s var(--ease),color .2s var(--ease),transform .2s var(--ease); }
        .page-link:hover { color:var(--navy); background:#ffedbd; transform:translateY(-1px); }
        .page-item.active .page-link { background:var(--navy); color:#fff; }
        .page-item.disabled .page-link { color:#94a4a9; }
        .detail-image { display:block; width:100%; height:auto; aspect-ratio:4/3; object-fit:cover; border-radius:1.25rem; background:#edf2f1; box-shadow:0 18px 40px #102c3b18; }
        @media (prefers-reduced-motion: reduce) { *,*::before,*::after { scroll-behavior:auto!important; transition-duration:.01ms!important; animation-duration:.01ms!important; } }
    </style>
    @stack('head')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('home') }}">📷 {{ $profile?->name ?? 'Halo Cam' }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button>
        <div id="nav" class="collapse navbar-collapse"><div class="navbar-nav ms-auto align-items-lg-center">
            <a class="nav-link" href="{{ route('products.index') }}">Kamera</a>
            <a class="nav-link" href="{{ route('articles.index') }}">Artikel</a>
            <a class="nav-link" href="{{ route('gallery.index') }}">Galeri</a>
            <a class="nav-link" href="{{ route('admin.login') }}">Admin</a>
        </div></div>
    </div>
</nav>
@yield('content')
<footer class="footer py-4 mt-5"><div class="container d-flex flex-column flex-md-row justify-content-between gap-3">
    <div><strong>{{ $profile?->name ?? 'Halo Cam' }}</strong><div>{{ $profile?->tagline ?? 'Temukan kamera untuk setiap cerita.' }}</div><div class="small mt-2">{{ $profile?->address }}</div></div>
    <div class="small mt-2 mt-md-0 d-flex flex-column gap-2">
        @if($profile?->phone)<a target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/^0/','62',preg_replace('/\D/','',$profile->phone)) }}">WhatsApp: {{ $profile->phone }}</a>@endif
        @if($profile?->email)<a href="mailto:{{ $profile->email }}">Email: {{ $profile->email }}</a>@endif
    </div>
</div></footer>
<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
