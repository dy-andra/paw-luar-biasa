@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Transaksi Baru</h1>
    <p class="page-subtitle">Masukkan layanan dan produk yang dibeli pelanggan.</p>
</div>

<form action="{{ route('transactions.store') }}" method="POST" id="transaction-form">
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

        <div id="stock-validation-alert" class="alert alert-danger d-none mt-2 mb-2" role="alert"></div>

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
        <button type="submit" class="btn btn-army" id="submit-transaction">Simpan Transaksi</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

@endsection

@push('scripts')
@php
    $productStockMap = $products->mapWithKeys(function ($product) {
        return [
            $product->id => [
                'name' => $product->product_name,
                'stock' => (int) $product->stock,
            ],
        ];
    });
@endphp
<script>
    let serviceIndex = 0;
    let productIndex = 0;

    const productStockData = @json($productStockMap);
    const oldServices = @json(old('services', []));
    const oldProducts = @json(old('products', []));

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
            <option value="{{ $product->id }}" data-stock="{{ (int) $product->stock }}">
                {{ $product->product_name }} - Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
            </option>
        @endforeach
    `;

    function appendServiceRow(selectedId = '', quantity = 1) {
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
                           class="form-control" min="1" value="${quantity}">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger w-100 remove-row">
                        Hapus
                    </button>
                </div>
            </div>
        `);

        if (selectedId !== '') {
            const selectEl = container.querySelector(`select[name="services[${index}][service_id]"]`);
            if (selectEl) selectEl.value = String(selectedId);
        }
    }

    function appendProductRow(selectedId = '', quantity = 1) {
        const container = document.getElementById('product-container');
        const index = productIndex++;

        container.insertAdjacentHTML('beforeend', `
            <div class="row g-2 align-items-end mb-3 product-row">
                <div class="col-md-7">
                    <label class="form-label">Pilih Produk</label>
                    <select name="products[${index}][product_id]" class="form-select product-select">
                        ${productOptions}
                    </select>
                    <small class="text-muted stock-info"></small>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="products[${index}][quantity]"
                           class="form-control product-qty" min="1" value="${quantity}">
                    <div class="invalid-feedback stock-feedback"></div>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger w-100 remove-row">
                        Hapus
                    </button>
                </div>
            </div>
        `);

        const row = container.lastElementChild;
        const selectEl = row.querySelector('.product-select');
        const qtyEl = row.querySelector('.product-qty');

        if (selectedId !== '') {
            selectEl.value = String(selectedId);
        }

        qtyEl.value = quantity;
        validateStockRows(false);
    }

    function validateStockRows(showAlert = true) {
        const rows = Array.from(document.querySelectorAll('#product-container .product-row'));
        const totalsByProduct = {};

        rows.forEach((row) => {
            const productId = row.querySelector('.product-select').value;
            const qty = parseInt(row.querySelector('.product-qty').value, 10) || 0;

            if (productId && qty > 0) {
                totalsByProduct[productId] = (totalsByProduct[productId] || 0) + qty;
            }
        });

        let hasStockError = false;
        const messages = [];

        rows.forEach((row) => {
            const productId = row.querySelector('.product-select').value;
            const qtyInput = row.querySelector('.product-qty');
            const feedbackEl = row.querySelector('.stock-feedback');
            const infoEl = row.querySelector('.stock-info');

            qtyInput.classList.remove('is-invalid');
            qtyInput.removeAttribute('max');
            feedbackEl.textContent = '';

            if (!productId || !productStockData[productId]) {
                infoEl.textContent = '';
                return;
            }

            const product = productStockData[productId];
            infoEl.textContent = `Stok tersedia: ${product.stock}`;

            if (product.stock > 0) {
                qtyInput.setAttribute('max', product.stock);
            }

            const totalRequested = totalsByProduct[productId] || 0;
            if (totalRequested > product.stock) {
                hasStockError = true;
                qtyInput.classList.add('is-invalid');
                const msg = `Stok ${product.name} tidak mencukupi. Stok tersedia: ${product.stock}, total diminta: ${totalRequested}.`;
                feedbackEl.textContent = msg;
                if (!messages.includes(msg)) {
                    messages.push(msg);
                }
            }
        });

        const alertBox = document.getElementById('stock-validation-alert');
        if (hasStockError) {
            alertBox.innerHTML = messages.map((m) => `<div>${m}</div>`).join('');
            if (showAlert) {
                alertBox.classList.remove('d-none');
            }
        } else {
            alertBox.classList.add('d-none');
            alertBox.innerHTML = '';
        }

        return !hasStockError;
    }

    document.getElementById('add-service').addEventListener('click', function () {
        appendServiceRow();
    });

    document.getElementById('add-product').addEventListener('click', function () {
        appendProductRow();
    });

    document.addEventListener('change', function (event) {
        if (event.target.classList.contains('product-select') || event.target.classList.contains('product-qty')) {
            validateStockRows(true);
        }
    });

    document.addEventListener('input', function (event) {
        if (event.target.classList.contains('product-qty')) {
            validateStockRows(true);
        }
    });

    document.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-row')) {
            event.target.closest('.service-row, .product-row').remove();
            validateStockRows(true);
        }
    });

    document.getElementById('transaction-form').addEventListener('submit', function (event) {
        if (!validateStockRows(true)) {
            event.preventDefault();
            const alertBox = document.getElementById('stock-validation-alert');
            alertBox.classList.remove('d-none');
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    });

    if (Array.isArray(oldServices)) {
        oldServices.forEach((item) => {
            appendServiceRow(item.service_id ?? '', item.quantity ?? 1);
        });
    }

    if (Array.isArray(oldProducts)) {
        oldProducts.forEach((item) => {
            appendProductRow(item.product_id ?? '', item.quantity ?? 1);
        });
    }
</script>
@endpush