@extends('layouts.app')

@section('title', 'Laporan')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Laporan Transaksi</h1>
    <p class="page-subtitle">Ringkasan transaksi dan pendapatan Batalion Barbershop.</p>
</div>

<div class="card p-4 mb-4">
    <form action="{{ route('reports.index') }}" method="GET">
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
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <small class="text-muted">Total Transaksi Selesai</small>
            <h3 class="fw-bold mt-2">{{ $totalTransactions }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 h-100">
            <small class="text-muted">Total Pendapatan</small>
            <h3 class="fw-bold mt-2">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 h-100">
            <small class="text-muted">Total Komisi</small>
            <h3 class="fw-bold mt-2">
                Rp {{ number_format($totalCommission, 0, ',', '.') }}
            </h3>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h5 class="fw-bold mb-0">Detail Transaksi</h5>

    <a href="{{ route('reports.exportCsv', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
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
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Capster</th>
                    <th>Dibuat Oleh</th>
                    <th>Pembayaran</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $transaction->invoice_number }}</td>
                        <td>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $transaction->capster->name }}</td>
                        <td>{{ $transaction->createdBy->name }}</td>
                        <td>{{ strtoupper($transaction->payment_method ?? '-') }}</td>
                        <td class="text-end">
                            Rp {{ number_format($transaction->total, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada transaksi pada rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection