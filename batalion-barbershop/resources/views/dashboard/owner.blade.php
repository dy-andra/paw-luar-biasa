@extends('layouts.app')

@section('title', 'Dashboard Owner')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Dashboard Owner</h1>
    <p class="page-subtitle">Ringkasan operasional Batalion Barbershop hari ini.</p>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="card p-3 h-100">
            <p class="text-muted small mb-2">Transaksi Hari Ini</p>
            <h3 class="fw-bold">{{ $todayTransactions }}</h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <p class="text-muted small mb-0">Ringkasan Pendapatan</p>

                <form action="{{ route('dashboard') }}" method="GET">
                    <select name="period" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="today" {{ $selectedPeriod === 'today' ? 'selected' : '' }}>
                            Hari Ini
                        </option>
                        <option value="week" {{ $selectedPeriod === 'week' ? 'selected' : '' }}>
                            Minggu Ini
                        </option>
                        <option value="month" {{ $selectedPeriod === 'month' ? 'selected' : '' }}>
                            Bulan Ini
                        </option>
                    </select>
                </form>
            </div>

            <h3 class="fw-bold">
                Rp {{ number_format($periodRevenue, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card p-3 h-100">
            <p class="text-muted small mb-2">Total Layanan</p>
            <h3 class="fw-bold">{{ $totalServices }}</h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card p-3 h-100">
            <p class="text-muted small mb-2">Total Produk</p>
            <h3 class="fw-bold">{{ $totalProducts }}</h3>
        </div>
    </div>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="card p-3">
            <p class="text-muted small mb-2">Karyawan Aktif</p>
            <h3 class="fw-bold">{{ $totalEmployees }}</h3>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <p class="text-muted small mb-2">Produk Stok Menipis</p>
            <h3 class="fw-bold text-danger">{{ $lowStockProducts->count() }}</h3>
        </div>
    </div>

</div>

<div class="card p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Peringatan Stok</h5>
        <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-outline-secondary">
            Lihat Stok
        </a>
    </div>

    @if($lowStockProducts->isEmpty())
        <p class="text-muted mb-0">Semua stok produk masih mencukupi.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Stok Saat Ini</th>
                        <th>Minimum Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lowStockProducts as $product)
                        <tr>
                            <td>{{ $product->product_name }}</td>
                            <td class="text-danger fw-bold">{{ $product->stock }}</td>
                            <td>{{ $product->minimum_stock }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="card p-3">
    <h5 class="fw-bold mb-3">Transaksi Terbaru</h5>

    @if($recentTransactions->isEmpty())
        <p class="text-muted mb-0">Belum ada transaksi.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Capster</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentTransactions as $transaction)
                        <tr>
                            <td>
                                <a href="{{ route('transactions.show', $transaction->id) }}">
                                    {{ $transaction->invoice_number }}
                                </a>
                            </td>
                            <td>{{ $transaction->capster->name }}</td>
                            <td>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td>Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
