<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Fruit Commerce Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--leaf:#1f8a4c;--leaf2:#2bb673;--orange:#ff7a18;}
        body{background: radial-gradient(1200px 600px at 15% 10%, rgba(43,182,115,.18), transparent 60%), radial-gradient(900px 500px at 85% 0%, rgba(255,122,24,.14), transparent 55%), #f6fbf7;}
        .sidebar{position:fixed;top:0;left:0;height:100vh;width:260px;background:rgba(255,255,255,.86);backdrop-filter: blur(10px);border-right: 1px solid rgba(31,138,76,.10);box-shadow: 0 10px 30px rgba(0,0,0,.04)}
        .leaf-badge{width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--leaf2),var(--leaf));box-shadow:0 10px 25px rgba(31,138,76,.25)}
        .sidebar .nav-link{color:#2b3a34;border-radius:12px;margin:6px 12px;padding:10px 12px}
        .sidebar .nav-link:hover{background: rgba(31,138,76,.08);color: var(--leaf)}
        .sidebar .nav-link.active{background: linear-gradient(90deg, rgba(43,182,115,.14), rgba(255,122,24,.10));color:#0b3a22;border:1px solid rgba(31,138,76,.15)}
        .content{margin-left:260px;min-height:100vh}
        .topbar{background: rgba(255,255,255,.88);backdrop-filter: blur(10px);border-bottom: 1px solid rgba(31,138,76,.10)}
        .card-soft{background: rgba(255,255,255,.92);border:1px solid rgba(31,138,76,.10);border-radius:16px;box-shadow: 0 12px 30px rgba(16,120,68,.08)}
    </style>
    @yield('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="leaf-badge"></div>
                <div>
                    <div class="fw-semibold"><span class="text-success">Fruit</span> <span class="text-dark">Commerce</span></div>
                    <div class="small text-muted">{{ session('role') === 'admin' ? 'Admin Panel' : 'Editor Panel' }}</div>
                </div>
            </div>
        </div>

        <nav class="px-2 mt-1">
            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>

            <div class="px-3 mt-3 small text-muted">Management</div>

            @if(session('role') === 'admin')
                <a class="nav-link" href="{{ route('admin.users.index') ?? '#' }}">Users</a>
            @endif

            <a class="nav-link" href="{{ route('editor.products.index') ?? '#' }}">Products</a>
            <a class="nav-link" href="{{ route('editor.orders.index') ?? '#' }}">Orders</a>

            <form method="POST" action="{{ route('logout') ?? '#' }}" class="px-2 mt-2">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100" style="border-radius:12px">Logout</button>
            </form>
        </nav>
    </aside>

    <main class="content">
        <header class="topbar py-3 px-4 d-flex align-items-center justify-content-between">
            <div>
                <div class="fw-semibold">@yield('header', 'Overview')</div>
                <div class="small text-muted">Fresh organic fruit theme</div>
            </div>

            <div class="text-end">
                <div class="fw-semibold">{{ session('role', 'customer') }}</div>
                <div class="small text-muted">Signed in</div>
            </div>
        </header>

        <section class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card card-soft shadow-none">
                <div class="card-body">
                    @yield('content')
                </div>
            </div>
        </section>
    </main>

    @yield('scripts')
</body>
</html>
