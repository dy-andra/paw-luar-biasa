@extends('layouts.app')

@section('title', 'Laporan Stok')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Laporan Stok</h1>
    <p class="page-subtitle">Ringkasan pergerakan stok produk Batalion Barbershop.</p>
</div>

<div class="card p-4 mb-4">
    <form action="{{ route('reports.stock') }}" method="GET">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control"
                       value="{{ $startDate }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control"
                       value="{{ $endDate }}">
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-army">Terapkan</button>
                <a href="{{ route('reports.stock') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <small class="text-muted">Total Pergerakan</small>
            <h3 class="fw-bold mt-2">{{ $totalMovements }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 h-100">
            <small class="text-muted">Total Stok Masuk</small>
            <h3 class="fw-bold mt-2">{{ $totalIn }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 h-100">
            <small class="text-muted">Total Stok Keluar</small>
            <h3 class="fw-bold mt-2">{{ $totalOut }}</h3>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h5 class="fw-bold mb-0">Detail Pergerakan Stok</h5>

    <a href="{{ route('reports.stock.exportCsv', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
       class="btn btn-outline-success">
        Export CSV
    </a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Tipe</th>
                    <th class="text-end">Jumlah</th>
                    <th>Dicatat Oleh</th>
                    <th>Catatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                        <td class="fw-semibold">{{ $movement->product->product_name ?? '-' }}</td>
                        <td>
                            @if($movement->movement_type === 'in')
                                <span class="badge bg-success">Masuk</span>
                            @else
                                <span class="badge bg-danger">Keluar</span>
                            @endif
                        </td>
                        <td class="text-end">
                            {{ $movement->movement_type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
                        </td>
                        <td>{{ $movement->createdBy->name ?? '-' }}</td>
                        <td>{{ $movement->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada pergerakan stok pada rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
