@extends('layouts.store')

@section('title','Home')

@section('content')
    <div class="py-4">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <div class="small text-success fw-semibold">Fresh • Clean • Nature</div>
                <h1 class="h3 fw-bold mb-0" style="letter-spacing:-0.02em">Fruit Shop</h1>
                <div class="small text-muted mt-1">Curated produce delivered with care.</div>
            </div>
            <div class="text-muted small">Showing <span class="fw-semibold">{{ $products->count() }}</span> items</div>
        </div>

        <div class="row g-4">
            @foreach($products as $p)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0" style="background:rgba(255,255,255,.86); border:1px solid rgba(31,138,76,.10)">
                        <div class="position-relative">
                            <div style="height:200px; background:rgba(31,138,76,.06); display:flex; align-items:center; justify-content:center; overflow:hidden; border-bottom:1px solid rgba(31,138,76,.10)">
                                @if($p->image)
                                    <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}" style="width:100%; height:100%; object-fit:cover;"/>
                                @else
                                    <div style="width:120px;height:120px;border-radius:36px;background:rgba(31,138,76,.08);border:1px dashed rgba(31,138,76,.22)"></div>
                                @endif
                            </div>
                            <div class="position-absolute top-0 end-0 p-3">
                                @if($p->category?->name)
                                    <span class="badge rounded-pill" style="background:rgba(31,138,76,.10); border:1px solid rgba(31,138,76,.22); color:#198754">{{ $p->category->name }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div>
                                    <div class="fw-bold" style="font-size:1.05rem; line-height:1.25">{{ $p->name }}</div>
                                    <div class="small text-muted mt-1">Clean taste. Peak freshness.</div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold" style="color:rgb(255,122,24)">{{ number_format((float)$p->price, 0, ',', '.') }} ₫</div>
                                    <div class="small text-muted">per item</div>
                                </div>
                            </div>

                            <div class="mt-3 d-grid">
                                <form method="POST" action="{{ route('cart.add') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                                    <input type="hidden" name="quantity" value="1">

                                    <button type="submit" class="btn" style="background:linear-gradient(135deg, rgba(31,138,76,1), rgba(43,182,115,1)); color:white; border-radius:14px; box-shadow:0 10px 22px rgba(31,138,76,.18); font-weight:600;">
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($products->isEmpty())
            <div class="alert" style="background:rgba(31,138,76,.08); border:1px solid rgba(31,138,76,.18); border-radius:16px">
                No products found.
            </div>
        @endif
    </div>
@endsection
