@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title">Detail Produk</h1>
        <p class="page-subtitle mb-0">Informasi lengkap produk.</p>
    </div>

    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<div class="card p-4">

    <div class="mb-4">
        <p class="text-muted small mb-1">Nama Produk</p>
        <h4 class="fw-bold">{{ $product->product_name }}</h4>
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Deskripsi</p>
        <p class="mb-0">{{ $product->description ?: 'Tidak ada deskripsi.' }}</p>
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Harga</p>
        <h5 class="fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</h5>
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Stok Saat Ini</p>
        <h5 class="fw-bold">{{ $product->stock }} unit</h5>
        <small class="text-muted">Minimum stok: {{ $product->minimum_stock }} unit</small>
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Status Stok</p>
        @if($product->stock <= $product->minimum_stock)
            <span class="badge bg-danger">Stok Menipis</span>
        @else
            <span class="badge bg-success">Mencukupi</span>
        @endif
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Status Produk</p>
        @if($product->is_active)
            <span class="badge bg-success">Aktif</span>
        @else
            <span class="badge bg-secondary">Nonaktif</span>
        @endif
    </div>

    <div>
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-army">
            Edit Produk
        </a>
    </div>

</div>

@endsection
