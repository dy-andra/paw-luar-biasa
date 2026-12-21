@extends('layouts.app')

@section('title', 'Data Transaksi')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title">Data Transaksi</h1>
        <p class="page-subtitle mb-0">Kelola transaksi Batalion Barbershop.</p>
    </div>

    <a href="{{ route('transactions.create') }}" class="btn btn-army">
        + Transaksi Baru
    </a>
</div>

<div class="card p-3 mb-4">
    <form method="GET" action="{{ route('transactions.index') }}" class="row g-3 align-items-end">
        <div class="col-12 col-sm-6 col-md-3">
            <label for="start_date" class="form-label mb-1">Dari Tanggal</label>
            <input type="date"
                   id="start_date"
                   name="start_date"
                   value="{{ request('start_date') }}"
                   class="form-control">
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <label for="end_date" class="form-label mb-1">Sampai Tanggal</label>
            <input type="date"
                   id="end_date"
                   name="end_date"
                   value="{{ request('end_date') }}"
                   class="form-control">
        </div>

        <div class="col-12 col-sm-6 col-md-2">
            <label for="status" class="form-label mb-1">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <div class="col-12 col-sm-6 col-md-2">
            <label for="sort" class="form-label mb-1">Urutkan</label>
            <select id="sort" name="sort" class="form-select">
                <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                <option value="total_desc" {{ request('sort') == 'total_desc' ? 'selected' : '' }}>Total Tertinggi</option>
                <option value="total_asc" {{ request('sort') == 'total_asc' ? 'selected' : '' }}>Total Terendah</option>
                <option value="invoice_asc" {{ request('sort') == 'invoice_asc' ? 'selected' : '' }}>Invoice (A–Z)</option>
                <option value="invoice_desc" {{ request('sort') == 'invoice_desc' ? 'selected' : '' }}>Invoice (Z–A)</option>
            </select>
        </div>

        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-army w-100">
                Terapkan
            </button>
            @if(request()->hasAny(['start_date', 'end_date', 'status', 'sort']))
                <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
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
                    <th>No. Invoice</th>
                    <th>Tanggal</th>
                    <th>Capster</th>
                    <th>Dibuat Oleh</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ method_exists($transactions, 'firstItem') ? $transactions->firstItem() + $loop->index : $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $transaction->invoice_number }}</td>
                        <td>{{ optional($transaction->transaction_date)->format('d/m/Y H:i') }}</td>
                        <td>{{ optional($transaction->capster)->name ?? '-' }}</td>
                        <td>{{ optional($transaction->createdBy)->name ?? '-' }}</td>
                        <td>Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                        <td>
                            @if($transaction->status == 'menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif($transaction->status == 'diproses')
                                <span class="badge bg-primary">Diproses</span>
                            @elseif($transaction->status == 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-danger">Dibatalkan</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('transactions.show', $transaction->id) }}"
                               class="btn btn-sm btn-outline-secondary">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($transactions, 'links'))
        <div class="mt-3">
            {{ $transactions->appends(request()->query())->links() }}
        </div>
    @endif
</div>

@endsection