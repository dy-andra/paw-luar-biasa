@extends('layouts.app')

@section('title', 'Catat Pergerakan Stok')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Catat Pergerakan Stok</h1>
    <p class="page-subtitle">Catat stok masuk atau stok keluar secara manual.</p>
</div>

<div class="card p-4">
    <form action="{{ route('stock-movements.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Produk</label>
            <select name="product_id"
                    class="form-select @error('product_id') is-invalid @enderror"
                    required>
                <option value="">-- Pilih Produk --</option>

                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->product_name }} (Stok saat ini: {{ $product->stock }})
                    </option>
                @endforeach
            </select>

            @error('product_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Jenis Pergerakan</label>
            <select name="movement_type"
                    class="form-select @error('movement_type') is-invalid @enderror"
                    required>
                <option value="">-- Pilih Jenis --</option>
                <option value="in" {{ old('movement_type') == 'in' ? 'selected' : '' }}>
                    Stok Masuk
                </option>
                <option value="out" {{ old('movement_type') == 'out' ? 'selected' : '' }}>
                    Stok Keluar
                </option>
            </select>

            @error('movement_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Jumlah</label>
            <input type="number" name="quantity"
                   class="form-control @error('quantity') is-invalid @enderror"
                   value="{{ old('quantity') }}"
                   min="1" placeholder="Masukkan jumlah" required>

            @error('quantity')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Keterangan</label>
            <textarea name="notes" rows="3"
                      class="form-control @error('notes') is-invalid @enderror"
                      placeholder="Contoh: Restock barang dari supplier">{{ old('notes') }}</textarea>

            @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-army">Simpan Pergerakan</button>
            <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
