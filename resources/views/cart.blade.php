@extends('layouts.store')

@section('title', 'Cart')

@section('content')
    <div class="py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <div class="small text-success fw-semibold">Your Cart</div>
                <h1 class="h3 fw-bold mb-0" style="letter-spacing:-0.02em">Shopping Basket</h1>
                <div class="small text-muted mt-1">Review items and proceed to checkout.</div>
            </div>
        </div>

        <div class="card shadow-sm border-0" style="background:rgba(255,255,255,.86); border:1px solid rgba(31,138,76,.10); border-radius:18px">
            <div class="card-body">
                @if ($cartItems->isEmpty())
                    <div class="text-center py-5">
                        <div class="mx-auto" style="width:110px; height:110px; border-radius:34px; background:rgba(31,138,76,.08); border:1px dashed rgba(31,138,76,.22); display:flex; align-items:center; justify-content:center; font-size:44px">🍓</div>
                        <div class="mt-3 fw-semibold">Your cart is empty.</div>
                        <div class="small text-muted mt-1">Add fresh fruit to get started.</div>
                        <div class="mt-3">
                            <a href="{{ route('home') }}" class="btn" style="background:rgba(31,138,76,.12); border:1px solid rgba(31,138,76,.22); border-radius:14px; font-weight:600;">
                                Back to Shop
                            </a>
                        </div>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th style="width:120px">Qty</th>
                                    <th style="width:180px">Price</th>
                                    <th style="width:140px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cartItems as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div style="width:54px;height:54px;border-radius:16px; overflow:hidden; background:rgba(31,138,76,.06); border:1px solid rgba(31,138,76,.10); display:flex; align-items:center; justify-content:center">
                                                    @if (! empty($item->product->image))
                                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" style="width:100%; height:100%; object-fit:cover" />
                                                    @else
                                                        <div style="width:22px;height:22px;border-radius:8px;background:rgba(31,138,76,.18)"></div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $item->product->name }}</div>
                                                    <div class="small text-muted">{{ $item->product->category?->name ?? 'Fruit' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $item->quantity }}</div>
                                        </td>
                                        <td class="fw-semibold">
                                            {{ number_format((float) $item->product->price * (int) $item->quantity, 0, ',', '.') }} ₫
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <form method="POST" action="{{ route('cart.remove') }}">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                                    <button type="submit" class="btn" style="background:rgba(255,122,24,.12); border:1px solid rgba(255,122,24,.25); border-radius:12px; font-weight:700;">-</button>
                                                </form>
                                                <form method="POST" action="{{ route('cart.add') }}">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn" style="background:rgba(31,138,76,.12); border:1px solid rgba(31,138,76,.22); border-radius:12px; font-weight:700;">+</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr class="my-4">

                    <form method="POST" action="{{ route('cart.checkout') }}">
                        @csrf
                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="fullname" class="form-control @error('fullname') is-invalid @enderror" value="{{ old('fullname') }}" required>
                                @error('fullname')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                                <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2" required>{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-end gap-3 flex-wrap">
                            <div class="text-end">
                                <div class="small text-muted">Total</div>
                                <div class="fs-4 fw-bold" style="color:rgb(255,122,24)">{{ number_format((float) $total, 0, ',', '.') }} ₫</div>
                            </div>
                            <button type="submit" class="btn text-white fw-semibold" style="background:linear-gradient(135deg, rgba(255,122,24,1), rgba(255,169,77,1)); border-radius:14px; box-shadow:0 14px 30px rgba(255,122,24,.22); border:0; padding:12px 18px;">
                                Xác nhận đặt hàng
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
