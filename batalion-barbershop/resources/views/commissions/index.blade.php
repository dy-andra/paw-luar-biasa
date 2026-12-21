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

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card p-4 mb-4">
    <form action="{{ route('commissions.index') }}" method="GET">
        <div class="row g-3 align-items-end">
            @if(auth()->user()->role == 'owner')
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Capster</label>
                    <select name="capster_id" class="form-select">
                        <option value="">Semua Capster</option>
                        @foreach($capsters as $capster)
                            <option value="{{ $capster->id }}"
                                {{ request('capster_id') == $capster->id ? 'selected' : '' }}>
                                {{ $capster->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-md-3">
                <label class="form-label fw-semibold">Bulan</label>
                <input type="month" name="month" class="form-control"
                       value="{{ request('month') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Urutkan</label>
                <select name="sort" class="form-select">
                    <option value="terbaru" {{ request('sort', 'terbaru') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="tertinggi" {{ request('sort') == 'tertinggi' ? 'selected' : '' }}>Komisi Tertinggi</option>
                    <option value="terendah" {{ request('sort') == 'terendah' ? 'selected' : '' }}>Komisi Terendah</option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-army">Terapkan</button>
                <a href="{{ route('commissions.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>
</div>

<div class="card p-3 mb-3">
    <small class="text-muted">Total Komisi (sesuai filter)</small>
    <h4 class="fw-bold mb-0 mt-1">Rp {{ number_format($totalAmount, 0, ',', '.') }}</h4>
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
                            {{ request()->hasAny(['capster_id', 'month'])
                                ? 'Tidak ada komisi yang sesuai dengan filter.'
                                : 'Belum ada riwayat komisi.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection