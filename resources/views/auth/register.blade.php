<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fruit Commerce - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--leaf:#1f8a4c;--leaf2:#2bb673;--orange:#ff7a18;}
        body{background: radial-gradient(1200px 600px at 15% 10%, rgba(43,182,115,.20), transparent 60%), radial-gradient(900px 500px at 85% 0%, rgba(255,122,24,.18), transparent 55%), linear-gradient(180deg, #f7fff9 0%, #ffffff 55%);min-height:100vh}
        .register-card{border:0;border-radius:18px;background:rgba(255,255,255,.92);box-shadow:0 14px 40px rgba(16,120,68,.10);border:1px solid rgba(31,138,76,.10)}
        .brand-pill{display:inline-flex;align-items:center;gap:10px;padding:10px 14px;border-radius:999px;background: linear-gradient(90deg, rgba(31,138,76,.12), rgba(255,122,24,.10));border:1px solid rgba(31,138,76,.15)}
        .leaf-dot{width:14px;height:14px;border-radius:50%;background: linear-gradient(180deg, var(--leaf2), var(--leaf));box-shadow:0 0 0 6px rgba(43,182,115,.15)}
        .btn-leaf{background: linear-gradient(135deg, var(--leaf2), var(--leaf));border:0}
        .btn-leaf:hover{filter:brightness(.98)}
        .form-control.is-invalid{border-color:#dc3545}
        .invalid-feedback{font-size:.875rem}
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-7 col-lg-5">
            <div class="text-center mb-4">
                <div class="brand-pill">
                    <span class="leaf-dot"></span>
                    <div class="fw-semibold">
                        <span class="text-success">Fruit</span>
                        <span class="text-dark">Commerce</span>
                    </div>
                </div>
                <div class="mt-3 text-muted">Create your account to start shopping.</div>
            </div>

            <div class="register-card p-4 p-md-5">
                <h3 class="mb-3 fw-semibold">Register</h3>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <div class="fw-semibold mb-1">Fix these issues</div>
                        <ul class="mb-0">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="Your full name"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="At least 6 characters"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Confirm Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Repeat your password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-leaf w-100 py-2 fw-semibold text-white">Create Account</button>

                    <div class="text-center mt-3 small text-muted">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none">Sign in</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
