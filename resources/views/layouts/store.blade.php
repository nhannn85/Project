<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Fruit Commerce')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--leaf:#1f8a4c;--leaf2:#2bb673;--orange:#ff7a18;--bg:#f6fbf7;}
        body{background: linear-gradient(180deg, #f7fff9 0%, var(--bg) 60%, #ffffff 100%);}
        .topnav{
            position:sticky;top:0;z-index:50;
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,.78);
            border-bottom: 1px solid rgba(31,138,76,.10);
        }
        .brand-mark{width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--leaf2),var(--leaf));box-shadow:0 10px 25px rgba(31,138,76,.22)}
        .btn-leaf{background:linear-gradient(135deg,var(--leaf2),var(--leaf));border:0}
        .btn-leaf:hover{filter:brightness(.98)}
        .card-soft{border-radius:18px;background:rgba(255,255,255,.95);box-shadow:0 14px 40px rgba(16,120,68,.07);border:1px solid rgba(31,138,76,.10)}
        .pill-outline{border:1px solid rgba(31,138,76,.22);background:rgba(31,138,76,.06);color:var(--leaf)}
    </style>
    @yield('styles')
</head>
<body>

<header class="topnav">
    <div class="container py-2">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <a class="d-flex align-items-center text-decoration-none" href="/">
                <span class="brand-mark"></span>
                <div class="ms-2">
                    <div class="fw-semibold" style="line-height:1.1">
                        <span class="text-success">Fruit</span> <span class="text-dark">Commerce</span>
                    </div>
                    <div class="small text-muted">Fresh, modern fruit store</div>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2">
                @php
                    $cartCount = auth()->check()
                        ? \App\Models\Cart::where('user_id', auth()->id())->sum('quantity')
                        : 0;
                @endphp

                <a href="{{ route('cart.index') }}" class="btn btn-outline-success position-relative rounded-pill pill-outline px-3 py-2">
                    Cart
                    @if ($cartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success" style="font-size:.7rem">{{ $cartCount }}</span>
                    @endif
                </a>

                @if (auth()->check())
                    <div class="d-flex align-items-center">
                        <span class="badge rounded-pill bg-light text-success border" style="border-color: rgba(31,138,76,.25)">
                            {{ session('role', auth()->user()->role ?? 'customer') }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger rounded-pill px-3 py-2">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-leaf rounded-pill px-3 py-2 text-white">Login</a>
                @endif
            </div>
        </div>
    </div>
</header>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
