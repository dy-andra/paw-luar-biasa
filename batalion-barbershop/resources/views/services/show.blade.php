@extends('layouts.app')

@section('title', 'Detail Layanan')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title">Detail Layanan</h1>
        <p class="page-subtitle mb-0">Informasi lengkap layanan.</p>
    </div>

    <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<div class="card p-4">
    <div class="mb-4">
        <p class="text-muted small mb-1">Nama Layanan</p>
        <h4 class="fw-bold">{{ $service->service_name }}</h4>
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Deskripsi</p>
        <p class="mb-0">{{ $service->description ?: 'Tidak ada deskripsi.' }}</p>
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Harga</p>
        <h5 class="fw-bold">
            Rp {{ number_format($service->price, 0, ',', '.') }}
        </h5>
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Status</p>

        @if($service->is_active)
            <span class="badge bg-success">Aktif</span>
        @else
            <span class="badge bg-secondary">Nonaktif</span>
        @endif
    </div>

    <div>
        <a href="{{ route('services.edit', $service->id) }}" class="btn btn-army">
            Edit Layanan
        </a>
    </div>
</div>

@endsection
