@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Transaksi Baru</h1>
    <p class="page-subtitle">Masukkan layanan dan produk yang dibeli pelanggan.</p>
</div>

<form action="{{ route('transactions.store') }}" method="POST">
    @csrf

    @if(auth()->user()->role === 'owner')
        <div class="mb-4">
            <label class="form-label fw-semibold">Capster yang Melayani</label>
            <select name="capster_id" class="form-select @error('capster_id') is-invalid @enderror" required>
                <option value="">-- Pilih Capster --</option>
                @foreach($capsters as $capster)
                    <option value="{{ $capster->id }}"
                        {{ old('capster_id') == $capster->id ? 'selected' : '' }}>
                        {{ $capster->name }} ({{ ucfirst($capster->role) }})
                    </option>
                @endforeach
            </select>
            @error('capster_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    @else
        <input type="hidden" name="capster_id" value="{{ auth()->id() }}">
    @endif

    <div class="card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">Layanan</h5>
            <button type="button" class="btn btn-sm btn-outline-success" id="add-service">
                + Tambah Layanan
            </button>
        </div>

        <div id="service-container"></div>

        @foreach ($errors->getMessages() as $key => $messages)
            @if ($key === 'services' || str_starts_with($key, 'services.'))
                @foreach ($messages as $message)
                    <div class="alert alert-danger mt-2 mb-2">
                        {{ $message }}
                    </div>
                @endforeach
            @endif
        @endforeach

        <small class="text-muted">Kosongkan jika transaksi hanya berupa pembelian produk.</small>
    </div>

    <div class="card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">Produk</h5>
            <button type="button" class="btn btn-sm btn-outline-success" id="add-product">
                + Tambah Produk
            </button>
        </div>

        <div id="product-container"></div>

        @foreach ($errors->getMessages() as $key => $messages)
            @if ($key === 'products' || str_starts_with($key, 'products.'))
                @foreach ($messages as $message)
                    <div class="alert alert-danger mt-2 mb-2">
                        {{ $message }}
                    </div>
                @endforeach
            @endif
        @endforeach

        <small class="text-muted">Kosongkan jika transaksi hanya berupa layanan.</small>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-army">Simpan Transaksi</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

@endsection

@push('scripts')
<script>
    let serviceIndex = 0;
    let productIndex = 0;

    const serviceOptions = `
        <option value="">-- Pilih Layanan --</option>
        @foreach($services as $service)
            <option value="{{ $service->id }}">
                {{ $service->service_name }} - Rp {{ number_format($service->price, 0, ',', '.') }}
            </option>
        @endforeach
    `;

    const productOptions = `
        <option value="">-- Pilih Produk --</option>
        @foreach($products as $product)
            <option value="{{ $product->id }}">
                {{ $product->product_name }} - Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
            </option>
        @endforeach
    `;

    document.getElementById('add-service').addEventListener('click', function () {
        const container = document.getElementById('service-container');
        const index = serviceIndex++;

        container.insertAdjacentHTML('beforeend', `
            <div class="row g-2 align-items-end mb-3 service-row">
                <div class="col-md-7">
                    <label class="form-label">Pilih Layanan</label>
                    <select name="services[${index}][service_id]" class="form-select">
                        ${serviceOptions}
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="services[${index}][quantity]"
                           class="form-control" min="1" value="1">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger w-100 remove-row">
                        Hapus
                    </button>
                </div>
            </div>
        `);
    });

    document.getElementById('add-product').addEventListener('click', function () {
        const container = document.getElementById('product-container');
        const index = productIndex++;

        container.insertAdjacentHTML('beforeend', `
            <div class="row g-2 align-items-end mb-3 product-row">
                <div class="col-md-7">
                    <label class="form-label">Pilih Produk</label>
                    <select name="products[${index}][product_id]" class="form-select">
                        ${productOptions}
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="products[${index}][quantity]"
                           class="form-control" min="1" value="1">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger w-100 remove-row">
                        Hapus
                    </button>
                </div>
            </div>
        `);
    });

    document.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-row')) {
            event.target.closest('.service-row, .product-row').remove();
        }
    });
</script>
@endpush
