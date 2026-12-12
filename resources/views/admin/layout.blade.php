<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | Halo Cam</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        :root { --navy:#102c3b; --teal:#153b4d; --gold:#ffd166; --ease:cubic-bezier(.2,.75,.25,1); }
        body { background:#f4f6f8; color:#18323e; }
        .topbar { background:var(--navy); }
        .sidebar { background:var(--teal); min-height:calc(100vh - 56px); }
        .sidebar a { display:block; color:#eaf5f8; padding:.72rem 1rem; margin:.15rem .55rem; border-radius:.75rem; text-decoration:none; transition:background .2s var(--ease),transform .2s var(--ease),color .2s var(--ease); }
        .sidebar a:hover,.sidebar a.active { background:#ffffff20; color:#fff; transform:translateX(3px); }
        .brand { color:var(--gold)!important; font-weight:850; }
        .card { border:0; border-radius:1rem; box-shadow:0 4px 18px #142c3b12; }
        a { color:#17647a; text-decoration:none; transition:color .2s var(--ease); }
        a:hover { color:#a76000; }
        .btn { border-radius:999px; font-weight:700; transition:transform .2s var(--ease),box-shadow .2s var(--ease),background-color .2s var(--ease),color .2s var(--ease); }
        .btn:hover { transform:translateY(-2px); box-shadow:0 8px 18px #102c3b22; }
        .btn:active { transform:translateY(0) scale(.98); }
        .btn-dark { background:var(--navy); border-color:var(--navy); }
        .btn-dark:hover { background:#214c60; border-color:#214c60; }
        .btn-outline-primary { color:#17647a; border-color:#a9c5cb; }
        .btn-outline-primary:hover { color:white; background:#17647a; border-color:#17647a; }
        .page-link { border:0; border-radius:999px!important; margin:0 .12rem; color:#17647a; transition:background-color .2s var(--ease),color .2s var(--ease),transform .2s var(--ease); }
        .page-link:hover { color:var(--navy); background:#ffedbd; transform:translateY(-1px); }
        .page-item.active .page-link { background:var(--navy); color:#fff; }
        .form-control,.form-select { border-radius:.75rem; }
        .form-control:focus,.form-select:focus { border-color:#d6a83f; box-shadow:0 0 0 .22rem #ffd16655; }
        :focus-visible { outline:3px solid #e9b849; outline-offset:3px; }
        @media(max-width:767.98px) { .sidebar { min-height:auto; padding:.55rem 0; } .sidebar a { display:inline-block; } }
        @media(prefers-reduced-motion:reduce) { *,*::before,*::after { transition-duration:.01ms!important; animation-duration:.01ms!important; } }
    </style>
</head>
<body>
<nav class="navbar topbar navbar-dark px-3 shadow-sm"><a class="navbar-brand brand" href="{{ route('admin.dashboard') }}">📷 Halo Cam Admin</a><div class="ms-auto text-white">{{ auth()->user()->name }} <form class="d-inline" action="{{ route('admin.logout') }}" method="POST">@csrf<button class="btn btn-sm btn-outline-light ms-2">Keluar</button></form></div></nav>
<div class="container-fluid"><div class="row">
    <aside class="col-md-2 sidebar px-0">
        <a class="{{ request()->routeIs('admin.dashboard')?'active':'' }}" href="{{ route('admin.dashboard') }}">Ringkasan</a>
        <a class="{{ request()->routeIs('admin.products.*')?'active':'' }}" href="{{ route('admin.products.index') }}">Katalog Kamera</a>
        <a class="{{ request()->routeIs('admin.articles.*')?'active':'' }}" href="{{ route('admin.articles.index') }}">Artikel</a>
        <a class="{{ request()->routeIs('admin.galleries.*')?'active':'' }}" href="{{ route('admin.galleries.index') }}">Galeri</a>
        <a class="{{ request()->routeIs('admin.profile.*')?'active':'' }}" href="{{ route('admin.profile.edit') }}">Profil Toko</a>
        <a href="{{ route('admin.reports.products') }}">Unduh Laporan PDF</a>
        <a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat Website ↗</a>
    </aside>
    <main class="col-md-10 p-3 p-lg-4">
        @if(session('success'))<div class="alert alert-success rounded-3">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger rounded-3"><strong>Periksa kembali isian:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</div></div>
<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
