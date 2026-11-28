@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Edit Produk</h1>
    <p class="page-subtitle">Perbarui informasi produk.</p>
</div>

<div class="card p-4">
    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Produk</label>
            <input type="text" name="product_name"
                   class="form-control @error('product_name') is-invalid @enderror"
                   value="{{ old('product_name', $product->product_name) }}" required>
            @error('product_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" rows="3"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Harga (Rp)</label>
            <input type="number" name="price" min="0"
                   class="form-control @error('price') is-invalid @enderror"
                   value="{{ old('price', $product->price) }}" required>
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Stok Saat Ini</label>
            <input type="number" class="form-control"
                   value="{{ $product->stock }}" disabled>
            <div class="form-text">
                Stok hanya dapat diubah melalui menu Pergerakan Stok.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Minimum Stok</label>
            <input type="number" name="minimum_stock" min="0"
                   class="form-control @error('minimum_stock') is-invalid @enderror"
                   value="{{ old('minimum_stock', $product->minimum_stock) }}" required>
            @error('minimum_stock')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Status Produk</label>
            <select name="is_active" class="form-select" required>
                <option value="1" {{ old('is_active', $product->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('is_active', $product->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-army">Simpan Perubahan</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
