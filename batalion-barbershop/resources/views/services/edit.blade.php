@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Edit Layanan</h1>
    <p class="page-subtitle">Perbarui informasi layanan.</p>
</div>

<div class="card p-4">
    <form action="{{ route('services.update', $service->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Layanan</label>
            <input
                type="text"
                name="service_name"
                class="form-control @error('service_name') is-invalid @enderror"
                value="{{ old('service_name', $service->service_name) }}"
                required
            >
            @error('service_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea
                name="description"
                class="form-control @error('description') is-invalid @enderror"
                rows="3"
            >{{ old('description', $service->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Harga (Rp)</label>
            <input
                type="number"
                name="price"
                class="form-control @error('price') is-invalid @enderror"
                value="{{ old('price', $service->price) }}"
                min="1"
                required
            >
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Status</label>
            <select name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                <option value="1" {{ old('is_active', $service->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="0" {{ old('is_active', $service->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
            @error('is_active')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-army">Simpan Perubahan</button>
            <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
