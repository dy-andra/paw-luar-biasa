@extends('layouts.app')

@section('title', 'Dashboard Capster')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Dashboard Capster</h1>
    <p class="page-subtitle">
        Selamat bekerja, {{ auth()->user()->name }}!
        Berikut ringkasan aktivitasmu.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <p class="text-muted small mb-0">Transaksi Selesai</p>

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

            <h2 class="fw-bold">{{ $myCompletedServices }}</h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4 h-100">
            <p class="text-muted small mb-2">Komisi Bulan Ini</p>
            <h2 class="fw-bold text-success">
                Rp {{ number_format($myCommissions, 0, ',', '.') }}
            </h2>
        </div>
    </div>

</div>

<div class="card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1">Transaksi</h5>
            <p class="text-muted small mb-0">
                Lihat dan kelola transaksi pelanggan.
            </p>
        </div>

        <a href="{{ route('transactions.create') }}" class="btn btn-army">
            + Transaksi Baru
        </a>
    </div>
</div>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">Transaksi Terbaru</h5>
            <p class="text-muted small mb-0">Aktivitas transaksi terbaru.</p>
        </div>

        <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary">
            Lihat Semua
        </a>
    </div>

    @if($recentTransactions->isEmpty())
        <p class="text-muted mb-0">Belum ada transaksi.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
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

                            <td>
                                {{ $transaction->transaction_date->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <span class="badge bg-secondary">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>

                            <td>
                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
