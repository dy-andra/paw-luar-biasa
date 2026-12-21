@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title mb-1">Tambah Produk</h1>
        <p class="page-subtitle mb-0">Tambahkan katalog retail maupun perlengkapan operasional Batalion Barbershop.</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
        &larr; Kembali ke Daftar
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
        <div class="fw-semibold mb-1">Periksa kembali input berikut:</div>
        <ul class="mb-0 small ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.store') }}" method="POST" novalidate>
    @csrf

    <div class="row g-4">
        {{-- Kolom Kiri: Form Utama --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4">
                <h6 class="text-uppercase text-muted fw-semibold small mb-3">Informasi Produk</h6>

                <div class="mb-3">
                    <label for="product_name" class="form-label fw-medium">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text"
                           id="product_name"
                           name="product_name"
                           value="{{ old('product_name') }}"
                           placeholder="Contoh: Clay Pomade Matte 100g"
                           class="form-control @error('product_name') is-invalid @enderror">
                    @error('product_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-medium">Deskripsi</label>
                    <textarea id="description"
                              name="description"
                              rows="3"
                              placeholder="Catatan hold, aroma, atau kegunaan produk..."
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="my-4">
                <h6 class="text-uppercase text-muted fw-semibold small mb-3">Harga & Inventaris</h6>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="price" class="form-label fw-medium">Harga <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number"
                                   id="price"
                                   name="price"
                                   step="500"
                                   value="{{ old('price', 0) }}"
                                   class="form-control @error('price') is-invalid @enderror">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="stock" class="form-label fw-medium">Stok Awal <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number"
                                   id="stock"
                                   name="stock"
                                   value="{{ old('stock', 0) }}"
                                   class="form-control @error('stock') is-invalid @enderror">
                            <span class="input-group-text">pcs</span>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Dicatat sebagai stok awal saat produk dibuat.</div>
                    </div>

                    <div class="col-md-4">
                        <label for="minimum_stock" class="form-label fw-medium">Minimum Stok <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number"
                                   id="minimum_stock"
                                   name="minimum_stock"
                                   value="{{ old('minimum_stock', 5) }}"
                                   class="form-control @error('minimum_stock') is-invalid @enderror">
                            <span class="input-group-text">pcs</span>
                            @error('minimum_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Pemicu badge <strong>Stok Menipis</strong>.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Status & Preview --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 mb-3">
                <h6 class="text-uppercase text-muted fw-semibold small mb-3">Publikasi</h6>

                <div class="mb-3">
                    <label for="is_active" class="form-label fw-medium">Status Produk</label>
                    <select id="is_active"
                            name="is_active"
                            class="form-select @error('is_active') is-invalid @enderror">
                        <option value="1" @selected(old('is_active', '1') == '1')>Aktif (Tampil di kasir & katalog)</option>
                        <option value="0" @selected(old('is_active', '1') == '0')>Nonaktif (Disembunyikan)</option>
                    </select>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="p-3 rounded bg-light border small">
                    <div class="text-muted mb-1">Preview Kartu Produk</div>
                    <div class="fw-semibold text-dark" id="previewName">{{ old('product_name') ?: 'Nama Produk' }}</div>
                    <div class="text-success fw-semibold mt-1" id="previewPrice">
                        Rp {{ number_format((float) old('price', 0), 0, ',', '.') }}
                    </div>
                    <div class="mt-2">
                        <span class="badge bg-secondary" id="previewBadge">Menunggu stok</span>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-army py-2 fw-medium">Simpan Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>

<script>
(() => {
    const nameInput = document.getElementById('product_name');
    const priceInput = document.getElementById('price');
    const stockInput = document.getElementById('stock');
    const minInput = document.getElementById('minimum_stock');
    const previewName = document.getElementById('previewName');
    const previewPrice = document.getElementById('previewPrice');
    const previewBadge = document.getElementById('previewBadge');

    function updatePreview() {
        const name = (nameInput?.value || '').trim();
        const price = Number(priceInput?.value || 0);
        const stock = Number(stockInput?.value || 0);
        const minStock = Number(minInput?.value || 0);

        if (previewName) previewName.textContent = name || 'Nama Produk';
        if (previewPrice) {
            previewPrice.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Number.isFinite(price) ? price : 0);
        }
        if (previewBadge) {
            if (stock <= 0) {
                previewBadge.className = 'badge bg-dark';
                previewBadge.textContent = 'Habis';
            } else if (stock <= minStock) {
                previewBadge.className = 'badge bg-danger';
                previewBadge.textContent = 'Stok Menipis';
            } else {
                previewBadge.className = 'badge bg-success';
                previewBadge.textContent = 'Mencukupi';
            }
        }
    }

    [nameInput, priceInput, stockInput, minInput].forEach(el => el?.addEventListener('input', updatePreview));
    updatePreview();
})();
</script>
@endsection