@extends('templates.layout')

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Edit Data Product</h1>
            </div>

            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="{{ route('products.index') }}">Products</a>
                        </li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card shadow-sm">

            <div class="card-header">
                <strong>Form Edit Product</strong>
            </div>

            <div class="card-body">

                <form action="{{ route('products.update', $product->id) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <!-- PRODUCT NAME -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name</label>

                        <input type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            maxlength="255"
                            value="{{ old('name', $product->name) }}"
                            required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- PRICE -->
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>

                        <input type="number"
                            id="price"
                            name="price"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price', $product->price) }}"
                            min="0"
                            max="99999999.99"
                            step="0.01"
                            required>

                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- STOCK -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock</label>

                        <input type="number"
                            id="stock"
                            name="stock"
                            class="form-control @error('stock') is-invalid @enderror"
                            value="{{ old('stock', $product->stock) }}"
                            min="0"
                            max="2147483647"
                            step="1"
                            required>

                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>

                        <textarea id="description"
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            rows="4">{{ old('description', $product->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- OLD IMAGE -->
                    <div class="mb-3">
                        <label class="form-label d-block">Foto Saat Ini</label>

                        @if($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                width="120"
                                height="120"
                                class="mb-2 rounded border"
                                style="object-fit: cover;"
                                alt="{{ $product->name }}">
                        @else
                            <p class="text-muted mb-2">
                                Foto produk belum tersedia atau file tidak ditemukan.
                            </p>
                        @endif
                    </div>

                    <!-- NEW IMAGE -->
                    <div class="mb-3">
                        <label for="image" class="form-label">Ganti Foto Product</label>

                        <input type="file"
                            id="image"
                            name="image"
                            class="form-control @error('image') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/jpg,image/webp">

                        <small class="text-muted d-block mt-1">
                            Kosongkan jika tidak ingin mengganti foto.
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </small>

                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="mt-2 d-none" id="edit-image-preview-wrapper">
                            <small class="text-muted d-block mb-1">Preview foto baru:</small>
                            <img id="edit-image-preview"
                                 src=""
                                 alt="Preview Foto Baru"
                                 width="120"
                                 height="120"
                                 class="rounded border"
                                 style="object-fit: cover;">
                        </div>
                    </div>

                    <!-- BUTTON -->
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Update Product
                    </button>

                    <a href="{{ route('products.index') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const imageInput = document.getElementById('image');
        const previewWrapper = document.getElementById('edit-image-preview-wrapper');
        const previewImg = document.getElementById('edit-image-preview');

        if (imageInput && previewWrapper && previewImg) {
            let objectUrl = null;
            imageInput.addEventListener('change', (event) => {
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
                const file = event.target.files?.[0];
                if (!file) {
                    previewWrapper.classList.add('d-none');
                    previewImg.removeAttribute('src');
                    return;
                }
                objectUrl = URL.createObjectURL(file);
                previewImg.src = objectUrl;
                previewWrapper.classList.remove('d-none');
            });
        }
    });
</script>
@endpush
