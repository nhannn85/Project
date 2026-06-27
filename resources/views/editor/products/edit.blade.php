@extends('layouts.editor')

@section('title','Edit Product')
@section('header','Edit Product')

@section('content')
    <form method="POST" action="{{ route('editor.products.update', $product->id) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <div class="card card-soft h-100">
                    <div class="card-body">
                        <div class="fw-semibold fs-5 mb-1">Product Image</div>
                        <div class="small text-muted mb-3">Update image (optional)</div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current</label>
                            <div class="d-flex justify-content-center">
                                @if($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" style="width:140px;height:140px;border-radius:34px;object-fit:cover;border:1px solid rgba(31,138,76,.12)"/>
                                @else
                                    <div style="width:140px;height:140px;border-radius:34px;background:rgba(31,138,76,.08);border:1px solid rgba(31,138,76,.12)"></div>
                                @endif
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-semibold">Upload new image</label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-8">
                <div class="card card-soft">
                    <div class="card-body">
                        <div class="fw-semibold fs-5 mb-2">Details</div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Category</label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                    @foreach($categories as $c)
                                        <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Product name</label>
                                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Price</label>
                                <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror" required>
                                @error('price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="small text-muted mt-1">Use VND (₫).</div>
                            </div>

                            <div class="col-12 d-flex gap-2 justify-content-end">
                                <a href="{{ route('editor.products.index') }}" class="btn btn-outline-success rounded-pill">Back</a>
                                <button type="submit" class="btn btn-primary rounded-pill px-4">Save</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

