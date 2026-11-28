@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title">Detail Transaksi</h1>
        <p class="page-subtitle mb-0">{{ $transaction->invoice_number }}</p>
    </div>

    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<div class="card p-4 mb-4">
    <div class="row g-3">
        <div class="col-md-6">
            <small class="text-muted">Nomor Invoice</small>
            <p class="fw-semibold">{{ $transaction->invoice_number }}</p>
        </div>

        <div class="col-md-6">
            <small class="text-muted">Tanggal Transaksi</small>
            <p class="fw-semibold">{{ $transaction->transaction_date->format('d/m/Y H:i') }}</p>
        </div>

        <div class="col-md-6">
            <small class="text-muted">Capster</small>
            <p class="fw-semibold">{{ $transaction->capster->name }}</p>
        </div>

        <div class="col-md-6">
            <small class="text-muted">Dibuat Oleh</small>
            <p class="fw-semibold">{{ $transaction->createdBy->name }}</p>
        </div>

        <div class="col-md-6">
            <small class="text-muted">Status</small>
            <p>
                @if($transaction->status == 'menunggu')
                    <span class="badge bg-warning text-dark">Menunggu</span>
                @elseif($transaction->status == 'diproses')
                    <span class="badge bg-primary">Diproses</span>
                @elseif($transaction->status == 'selesai')
                    <span class="badge bg-success">Selesai</span>
                @else
                    <span class="badge bg-danger">Dibatalkan</span>
                @endif
            </p>
        </div>

        <div class="col-md-6">
            <small class="text-muted">Metode Pembayaran</small>
            <p class="fw-semibold">
                {{ $transaction->payment_method ? strtoupper($transaction->payment_method) : '-' }}
            </p>
        </div>
    </div>
</div>

<div class="card p-4 mb-4">
    <h5 class="fw-bold mb-3">Rincian Layanan</h5>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaction->transactionServices as $item)
                    <tr>
                        <td>{{ $item->service->service_name }}</td>
                        <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Tidak ada layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card p-4 mb-4">
    <h5 class="fw-bold mb-3">Rincian Produk</h5>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaction->transactionProducts as $item)
                    <tr>
                        <td>{{ $item->product->product_name }}</td>
                        <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Tidak ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-top pt-3 text-end">
        <small class="text-muted">Total Transaksi</small>
        <h4 class="fw-bold">
            Rp {{ number_format($transaction->total, 0, ',', '.') }}
        </h4>
    </div>
</div>

@if(in_array($transaction->status, ['menunggu', 'diproses']))
    <div class="card p-4">
        <h5 class="fw-bold mb-3">Tindakan Transaksi</h5>

        @if($transaction->status == 'menunggu')
            <form action="{{ route('transactions.updateStatus', $transaction->id) }}"
                  method="POST" class="mb-3">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="diproses">

                <button type="submit" class="btn btn-primary">
                    Mulai Proses
                </button>
            </form>
        @elseif($transaction->status == 'diproses')
            <form action="{{ route('transactions.updateStatus', $transaction->id) }}"
                  method="POST" class="mb-3">
                @csrf
                @method('PATCH')

                <input type="hidden" name="status" value="selesai">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="">-- Pilih Pembayaran --</option>
                        <option value="cash">Cash</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success"
                    onclick="return confirm('Selesaikan transaksi ini? Stok dan komisi akan diproses.')">
                    Selesaikan Transaksi
                </button>
            </form>
        @endif

        <hr>

        <form action="{{ route('transactions.updateStatus', $transaction->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin membatalkan transaksi ini?')">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="dibatalkan">

            <button type="submit" class="btn btn-outline-danger">
                Batalkan Transaksi
            </button>
        </form>
    </div>
@else
    <div class="alert alert-secondary">
        Transaksi ini sudah {{ $transaction->status }} dan tidak dapat diubah lagi.
    </div>
@endif

@endsection
