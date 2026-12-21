@extends('layouts.app')

@section('title', 'Pergerakan Stok')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title">Pergerakan Stok</h1>
        <p class="page-subtitle mb-0">Riwayat stok masuk dan keluar produk.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('reports.stock') }}" class="btn btn-outline-success">
            Laporan Stok
        </a>

        <a href="{{ route('stock-movements.create') }}" class="btn btn-army">
            + Catat Pergerakan Stok
        </a>
    </div>
</div>

<div class="card p-3 mb-4">
    <form method="GET" action="{{ route('stock-movements.index') }}" class="row g-3 align-items-end">
        <div class="col-12 col-sm-6 col-md-4">
            <label for="movement_type" class="form-label mb-1">Jenis Pergerakan</label>
            <select id="movement_type" name="movement_type" class="form-select">
                <option value="">Semua Jenis</option>
                <option value="in" {{ request('movement_type') == 'in' ? 'selected' : '' }}>Stok Masuk</option>
                <option value="out" {{ request('movement_type') == 'out' ? 'selected' : '' }}>Stok Keluar</option>
            </select>
        </div>

        <div class="col-12 col-sm-6 col-md-4">
            <label for="sort" class="form-label mb-1">Urutkan Tanggal</label>
            <select id="sort" name="sort" class="form-select">
                <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
            </select>
        </div>

        <div class="col-12 col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-army w-100">
                Terapkan
            </button>
            @if(request()->hasAny(['movement_type', 'sort']))
                <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Jenis Pergerakan</th>
                    <th>Jumlah</th>
                    <th>Dicatat Oleh</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                        <td class="fw-semibold">{{ $movement->product->product_name }}</td>
                        <td>
                            @if($movement->movement_type == 'in')
                                <span class="badge bg-success">Stok Masuk</span>
                            @else
                                <span class="badge bg-danger">Stok Keluar</span>
                            @endif
                        </td>
                        <td class="fw-semibold">
                            {{ $movement->movement_type == 'in' ? '+' : '-' }}{{ $movement->quantity }}
                        </td>
                        <td>{{ $movement->createdBy->name }}</td>
                        <td>{{ $movement->notes ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada riwayat pergerakan stok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection