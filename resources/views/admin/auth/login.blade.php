<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | Halo Cam</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        :root { --navy:#102c3b; --gold:#ffd166; --ease:cubic-bezier(.2,.75,.25,1); }
        body { min-height:100vh; display:grid; place-items:center; padding:1.25rem; background:radial-gradient(circle at 15% 15%,#35687c 0,transparent 34%),linear-gradient(135deg,#102c3b,#183c4c 65%,#24566a); }
        .login-card { width:min(450px,100%); border:1px solid #ffffff88; border-radius:1.4rem; box-shadow:0 24px 70px #071a2480; }
        .brand { color:#9a6500; font-weight:900; letter-spacing:.03em; }
        .form-control { min-height:46px; border-radius:.8rem; }
        .form-control:focus { border-color:#d6a83f; box-shadow:0 0 0 .22rem #ffd16655; }
        .btn { border-radius:999px; min-height:46px; font-weight:750; transition:transform .2s var(--ease),box-shadow .2s var(--ease),background .2s var(--ease); }
        .btn-dark { background:linear-gradient(135deg,#102c3b,#24566a); border-color:#102c3b; }
        .btn-dark:hover { background:linear-gradient(135deg,#214c60,#32738a); border-color:#214c60; }
        .btn:hover { transform:translateY(-2px); box-shadow:0 8px 18px #102c3b22; }
        a { color:#17647a; text-decoration:none; transition:color .2s var(--ease); }
        a:hover { color:#a76000; }
        .back-link { display:inline-flex; align-items:center; gap:.4rem; padding:.45rem .75rem; border-radius:999px; background:#eef4f5; }
        :focus-visible { outline:3px solid #e9b849; outline-offset:3px; }
        @media (prefers-reduced-motion:reduce) { *,*::before,*::after { transition-duration:.01ms!important; animation-duration:.01ms!important; } }
    </style>
</head>
<body>
<main class="card login-card p-4 p-md-5">
    <div class="brand fs-3">📷 Halo Cam</div>
    <h1 class="h4 mt-3">Masuk ke dashboard</h1>
    <p class="text-secondary">Kelola katalog kamera dan konten toko.</p>
    @if($errors->any())<div class="alert alert-danger rounded-3">{{ $errors->first() }}</div>@endif
    <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        <label class="form-label" for="password">Kata sandi</label>
        <input class="form-control mb-3" id="password" type="password" name="password" autocomplete="current-password" required>
        <button class="btn btn-dark w-100">Masuk</button>
    </form>
    <div class="mt-3"><a class="back-link small" href="{{ route('home') }}">← Kembali ke website</a></div>
    <div class="small text-secondary mt-3">Akun awal: admin@halocam.local · HaloCam123!</div>
</main>
</body>
</html>
