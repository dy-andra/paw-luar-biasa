@extends('layouts.app')

@section('title', 'Data Layanan')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title">Data Layanan</h1>
        <p class="page-subtitle mb-0">Kelola daftar layanan Batalion Barbershop.</p>
    </div>

    <a href="{{ route('services.create') }}" class="btn btn-army">
        + Tambah Layanan
    </a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($services as $service)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $service->service_name }}
                        </td>

                        <td>
                            Rp {{ number_format($service->price, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($service->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>

                        <td class="text-end">
                            <a href="{{ route('services.show', $service->id) }}"
                               class="btn btn-sm btn-outline-secondary">
                                Detail
                            </a>

                            <a href="{{ route('services.edit', $service->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>

                            <form action="{{ route('services.destroy', $service->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada data layanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
