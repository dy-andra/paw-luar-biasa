@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Tambah Produk</h1>
    <p class="page-subtitle">Masukkan informasi produk baru.</p>
</div>

<div class="card p-4">
    {{-- 1. TARUH ALERT MERAH DI SINI (di atas form) --}}
    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <div class="fw-semibold mb-1">Periksa kembali data yang Anda masukkan:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 2. TAMBAHKAN novalidate agar pop-up kuning browser tidak muncul --}}
    <form action="{{ route('products.store') }}" method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Produk</label>
            <input type="text" name="product_name"
                   class="form-control @error('product_name') is-invalid @enderror"
                   value="{{ old('product_name') }}"
                   placeholder="Contoh: Pomade">
            @error('product_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" rows="3"
                      class="form-control @error('description') is-invalid @enderror"
                      placeholder="Deskripsi produk">{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- 3. UBAH type="number" -> type="text" & hapus min="0"/required agar huruf bisa masuk ke validasi Laravel --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Harga (Rp)</label>
            <input type="text" inputmode="numeric" name="price"
                   class="form-control @error('price') is-invalid @enderror"
                   value="{{ old('price') }}">
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Stok Awal</label>
            <input type="text" inputmode="numeric" name="stock"
                   class="form-control @error('stock') is-invalid @enderror"
                   value="{{ old('stock', 0) }}">
            @error('stock')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Stok awal dicatat saat produk pertama kali ditambahkan.</div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Minimum Stok</label>
            <input type="text" inputmode="numeric" name="minimum_stock"
                   class="form-control @error('minimum_stock') is-invalid @enderror"
                   value="{{ old('minimum_stock', 5) }}">
            @error('minimum_stock')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Status Produk</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-army">Simpan Produk</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection