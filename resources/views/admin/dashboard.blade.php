@extends('layouts.admin')

@section('title','Dashboard')
@section('header','Overview')

@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="card card-soft h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <div class="small text-muted">Total Users</div>
                            <div class="fs-2 fw-bold text-success">{{ $totalUsers }}</div>
                        </div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:54px;height:54px;background:rgba(31,138,76,.10);border:1px solid rgba(31,138,76,.18)">
                            <span style="font-size:20px">👥</span>
                        </div>
                    </div>
                    <div class="small text-muted mt-2">Admins, editors and customers</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card card-soft h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <div class="small text-muted">Total Products</div>
                            <div class="fs-2 fw-bold" style="color:rgb(255,122,24)">{{ $totalProducts }}</div>
                        </div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:54px;height:54px;background:rgba(255,122,24,.10);border:1px solid rgba(255,122,24,.22)">
                            <span style="font-size:20px">🍊</span>
                        </div>
                    </div>
                    <div class="small text-muted mt-2">Fruits available in catalog</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card card-soft h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <div class="small text-muted">Total Orders</div>
                            <div class="fs-2 fw-bold text-success">{{ $totalOrders }}</div>
                        </div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:54px;height:54px;background:rgba(43,182,115,.10);border:1px solid rgba(43,182,115,.20)">
                            <span style="font-size:20px">🧾</span>
                        </div>
                    </div>
                    <div class="small text-muted mt-2">Orders placed by customers</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-12">
            <div class="card card-soft">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                        <div>
                            <div class="fw-semibold fs-5">Welcome back</div>
                            <div class="small text-muted">Your Fruit Commerce admin workspace is ready.</div>
                        </div>
                        <div class="d-flex gap-2">
                            @if(session('role') === 'admin')
                                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-success rounded-pill">Manage Users</a>
                            @endif
                            <a href="{{ route('editor.products.index') }}" class="btn btn-leaf rounded-pill text-white">Manage Products</a>
                            <a href="{{ route('editor.orders.index') }}" class="btn btn-outline-success rounded-pill">View Orders</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

