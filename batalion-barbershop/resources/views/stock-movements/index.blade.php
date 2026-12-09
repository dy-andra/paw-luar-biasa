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