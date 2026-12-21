@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Tambah Layanan</h1>
    <p class="page-subtitle">Masukkan informasi layanan baru.</p>
</div>

<div class="card p-4">
    <form action="{{ route('services.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="service_name" class="form-label fw-semibold">
                Nama Layanan
            </label>
            <input
                type="text"
                name="service_name"
                id="service_name"
                class="form-control @error('service_name') is-invalid @enderror"
                value="{{ old('service_name') }}"
                placeholder="Contoh: Basic Cut"
                required
            >
            @error('service_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-semibold">
                Deskripsi
            </label>
            <textarea
                name="description"
                id="description"
                class="form-control @error('description') is-invalid @enderror"
                rows="3"
                placeholder="Masukkan deskripsi layanan"
            >{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label fw-semibold">
                Harga (Rp)
            </label>
            <input
                type="number"
                name="price"
                id="price"
                class="form-control @error('price') is-invalid @enderror"
                value="{{ old('price') }}"
                min="1"
                placeholder="Contoh: 45000"
                required
            >
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Status Layanan</label>
            <select name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                     Aktif
                </option>
                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
            @error('is_active')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-army">
                Simpan Layanan
            </button>

            <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
