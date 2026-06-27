@extends('layouts.editor')

@section('title','Products')
@section('header','Products')

@section('content')
    @if(session('success'))
        <div class="alert alert-success card-soft shadow-none">{{ session('success') }}</div>
    @endif

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <div class="fw-semibold fs-5">Product Catalog</div>
            <div class="small text-muted">Manage product details and images.</div>
        </div>
        <a href="{{ route('editor.products.create') }}" class="btn btn-success mb-3">Them san pham moi</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0 bg-white" style="border-radius:14px; overflow:hidden; border:1px solid rgba(31,138,76,.10)">
            <thead class="table-light">
                <tr>
                    <th style="width:78px">Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th style="width:140px">Price</th>
                    <th style="width:190px">Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($products as $p)
                <tr>
                    <td>
                        @if($p->image)
                            <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}" style="width:58px;height:58px;border-radius:16px;object-fit:cover;border:1px solid rgba(31,138,76,.12)"/>
                        @else
                            <div style="width:58px;height:58px;border-radius:16px;background:rgba(31,138,76,.08);border:1px solid rgba(31,138,76,.12)"></div>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $p->name }}</td>
                    <td>
                        <span class="badge rounded-pill bg-light text-success border" style="border-color: rgba(31,138,76,.25)">{{ $p->category?->name }}</span>
                    </td>
                    <td class="fw-semibold">{{ number_format((float)$p->price, 0, ',', '.') }} ₫</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('editor.products.edit', $p->id) }}" class="btn btn-outline-success btn-sm rounded-pill px-3">Edit</a>
                            <form method="POST" action="{{ route('editor.products.destroy', $p->id) }}" onsubmit="return confirm('Delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm rounded-pill px-3" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
