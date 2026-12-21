@extends('layouts.app')

@section('title', 'Pengaturan Komisi')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Pengaturan Komisi</h1>
    <p class="page-subtitle">Atur nominal komisi capster untuk setiap layanan.</p>
</div>

<div class="alert alert-info">
    Nominal komisi akan digunakan saat transaksi diselesaikan.
    Perubahan nominal hanya berlaku untuk transaksi berikutnya dan tidak mengubah riwayat komisi sebelumnya.
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Layanan</th>
                    <th>Harga Layanan</th>
                    <th>Komisi Saat Ini</th>
                    <th>Atur Komisi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($services as $service)
                    @php
                        $bag = 'service_' . $service->id;
                        $rowErrors = $errors->getBag($bag);
                        $currentValue = $service->serviceCommission?->commission_amount ?? 0;
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $service->service_name }}</td>
                        <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td>
                            @if($service->serviceCommission)
                                Rp {{ number_format($service->serviceCommission->commission_amount, 0, ',', '.') }}
                            @else
                                <span class="text-muted">Belum diatur</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('commissions.updateSettings', $service->id) }}"
                                method="POST" class="d-flex gap-2 flex-wrap">
                                @csrf
                                @method('PUT')

                                <input type="number"
                                    name="commission_amount"
                                    class="form-control form-control-sm @error('commission_amount', $bag) is-invalid @enderror"
                                    style="max-width: 150px;"
                                    min="0"
                                    max="{{ (int) $service->price }}"
                                    step="1"
                                    value="{{ $rowErrors->has('commission_amount') ? old('commission_amount') : $currentValue }}"
                                    required>

                                <button type="submit" class="btn btn-sm btn-army">
                                    Simpan
                                </button>

                                @if($rowErrors->has('commission_amount'))
                                    <div class="invalid-feedback d-block w-100">
                                        {{ $rowErrors->first('commission_amount') }}
                                    </div>
                                @endif
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada layanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
