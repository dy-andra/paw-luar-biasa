@extends('layouts.app')

@section('title', 'Riwayat Komisi')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title">Riwayat Komisi</h1>
        <p class="page-subtitle mb-0">Daftar komisi dari transaksi yang telah selesai.</p>
    </div>

    @if(auth()->user()->role == 'owner')
        <a href="{{ route('commissions.settings') }}" class="btn btn-army">
            Pengaturan Komisi
        </a>
    @endif
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Capster</th>
                    <th>No. Invoice</th>
                    <th>Layanan</th>
                    <th>Jumlah</th>
                    <th>Komisi</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($commissions as $commission)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $commission->capster->name }}</td>
                        <td>{{ $commission->transactionService->transaction->invoice_number }}</td>
                        <td>{{ $commission->transactionService->service->service_name }}</td>
                        <td>{{ $commission->transactionService->quantity }}</td>
                        <td class="fw-semibold">
                            Rp {{ number_format($commission->amount, 0, ',', '.') }}
                        </td>
                        <td>{{ $commission->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada riwayat komisi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
