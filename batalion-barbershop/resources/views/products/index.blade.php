@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title">Data Produk</h1>
        <p class="page-subtitle mb-0">Kelola produk yang dijual dan digunakan di barbershop.</p>
    </div>

    <a href="{{ route('products.create') }}" class="btn btn-army">
        + Tambah Produk
    </a>
</div>
<form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               class="form-control"
               placeholder="Cari nama produk...">
    </div>

    <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100">Cari</button>
        @if(request()->filled('search'))
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status Stok</th>
                    <th>Status Produk</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $product->product_name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>

                        <td>
                            @if($product->stock <= $product->minimum_stock)
                                <span class="badge bg-danger">Stok Menipis</span>
                            @else
                                <span class="badge bg-success">Mencukupi</span>
                            @endif
                        </td>

                        <td>
                            @if($product->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>

                        <td class="text-end">
                            <a href="{{ route('products.show', $product->id) }}"
                               class="btn btn-sm btn-outline-secondary">Detail</a>

                            <a href="{{ route('products.edit', $product->id) }}"
                               class="btn btn-sm btn-outline-primary">Edit</a>

                            <form action="{{ route('products.destroy', $product->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
