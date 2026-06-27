@extends('layouts.editor')

@section('title','Create Product')
@section('header','Create Product')

@section('content')
    <form method="POST" action="{{ route('editor.products.store') }}" enctype="multipart/form-data" novalidate>
        @csrf

        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <div class="card card-soft h-100">
                    <div class="card-body">
                        <div class="fw-semibold fs-5 mb-1">Product Image</div>
                        <div class="small text-muted mb-3">JPG, PNG, WEBP (max 2MB)</div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Upload image</label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="p-3 rounded-4" style="background:rgba(31,138,76,.06); border:1px dashed rgba(31,138,76,.22)">
                            <div class="small text-muted">Preview will appear after save.</div>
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
                                    <option value="" disabled selected>Choose category</option>
                                    @foreach($categories as $c)
                                        <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Product name</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Price</label>
                                <input type="number" name="price" step="0.01" value="{{ old('price') }}" class="form-control @error('price') is-invalid @enderror" required>
                                @error('price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="small text-muted mt-1">Use VND (₫).</div>
                            </div>

                            <div class="col-12 d-flex gap-2 justify-content-end">
                                <a href="{{ route('editor.products.index') }}" class="btn btn-outline-success rounded-pill">Cancel</a>
                                <button type="submit" class="btn btn-primary rounded-pill px-4">Create</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

