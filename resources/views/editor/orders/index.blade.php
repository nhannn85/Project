@extends('layouts.editor')

@section('title','Orders')
@section('header','Orders')

@section('content')
    @if(session('success'))
        <div class="alert alert-success card-soft shadow-none">{{ session('success') }}</div>
    @endif

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <div class="fw-semibold fs-5">Order Management</div>
            <div class="small text-muted">Newest first • Filter by date & status</div>
        </div>
    </div>

    <div class="card card-soft mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('editor.orders.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach(['pending','processing','completed','canceled'] as $s)
                            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-1 d-grid">
                    <button type="submit" class="btn btn-primary">Loc / Filter</button>
                </div>
            </form>

            <div class="mt-2">
                <a href="{{ route('editor.orders.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0 bg-white" style="border-radius:14px; overflow:hidden; border:1px solid rgba(31,138,76,.10)">
            <thead class="table-light">
            <tr>
                <th style="width:150px">Created</th>
                <th>Customer</th>
                <th>Status</th>
                <th style="width:180px">Total</th>
                <th style="width:160px">Details</th>
            </tr>
            </thead>
            <tbody>
            @forelse($orders as $o)
                <tr>
                    <td>{{ 
                        $o->created_at ? $o->created_at->format('Y-m-d H:i') : ''
                    }}</td>
                    <td class="fw-semibold">{{ $o->user?->name ?? 'Unknown' }}</td>
                    <td>
                        @php
                            $badgeClass = match($o->status){
                                'pending' => 'bg-warning text-dark',
                                'processing' => 'bg-info text-dark',
                                'completed' => 'bg-success',
                                'canceled' => 'bg-danger',
                                default => 'bg-light text-success border'
                            };
                        @endphp
                        <span class="badge rounded-pill {{ $badgeClass }}">{{ ucfirst($o->status) }}</span>
                    </td>
                    <td class="fw-semibold">{{ number_format((float)$o->total_amount, 0, ',', '.') }} ₫</td>
                    <td>
                        <a href="{{ route('editor.orders.show', $o->id) }}" class="btn btn-outline-success btn-sm rounded-pill px-3">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">No orders found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
