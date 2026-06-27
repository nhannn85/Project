@extends('layouts.editor')

@section('title','Order Details')
@section('header','Order Details')

@section('content')
    @if(session('success'))
        <div class="alert alert-success card-soft shadow-none">{{ session('success') }}</div>
    @endif

    <div class="row g-3">
        {{-- Customer Delivery Info --}}
        <div class="col-12">
            <div class="card card-soft border-success">
                <div class="card-body">
                    <div class="fw-semibold fs-5 mb-3 text-success">Customer Delivery Info</div>
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <div class="small text-muted">Full Name</div>
                            <div class="fw-semibold">{{ $order->fullname ?? $order->user?->name ?? 'N/A' }}</div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="small text-muted">Phone</div>
                            <div class="fw-semibold">{{ $order->phone ?? 'N/A' }}</div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="small text-muted">Address</div>
                            <div class="fw-semibold">{{ $order->address ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card card-soft">
                <div class="card-body">
                    <div class="fw-semibold fs-5 mb-2">Customer</div>
                    <div class="small text-muted mb-3">Order #{{ $order->id }}</div>

                    <div class="d-flex align-items-center gap-3">
                        <div style="width:52px;height:52px;border-radius:18px;background:rgba(31,138,76,.08);border:1px solid rgba(31,138,76,.12)"></div>
                        <div>
                            <div class="fw-semibold">{{ $order->user?->name ?? 'Unknown' }}</div>
                            <div class="small text-muted">{{ $order->user?->email ?? '' }}</div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <form method="POST" action="{{ route('editor.orders.updateStatus', $order->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-2">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Update Status</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach(['pending','processing','completed','canceled'] as $s)
                                        <option value="{{ $s }}" @selected(old('status', $order->status) === $s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 d-flex justify-content-end mt-2">
                                <button type="submit" class="btn btn-primary rounded-pill fw-semibold px-4">Update Status</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card card-soft">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <div class="fw-semibold fs-5">Items</div>
                            <div class="small text-muted">Purchased products</div>
                        </div>
                        <div class="fw-semibold">{{ number_format((float)$order->total_amount, 0, ',', '.') }} ₫</div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                            <tr>
                                <th style="width:72px">Image</th>
                                <th>Product</th>
                                <th style="width:110px">Qty</th>
                                <th style="width:160px">Price</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($order->orderDetails as $d)
                                <tr>
                                    <td>
                                        @if($d->product?->image)
                                            <img src="{{ asset('storage/'.$d->product->image) }}" alt="{{ $d->product?->name }}" style="width:54px;height:54px;border-radius:16px;object-fit:cover;border:1px solid rgba(31,138,76,.12)"/>
                                        @else
                                            <div style="width:54px;height:54px;border-radius:16px;background:rgba(31,138,76,.08);border:1px solid rgba(31,138,76,.12)"></div>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $d->product?->name ?? 'Unknown product' }}</td>
                                    <td class="fw-semibold">{{ $d->quantity }}</td>
                                    <td class="fw-semibold">{{ number_format((float)$d->price, 0, ',', '.') }} ₫</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="small text-muted mt-3">
                        Created: {{ $order->created_at ? $order->created_at->format('Y-m-d H:i') : '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
