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
    <form action="{{ route('services.index') }}" method="GET">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Cari Layanan</label>
                <input type="text" name="search" class="form-control"
                       placeholder="Nama layanan..." value="{{ request('search') }}">
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold">Harga Min (Rp)</label>
                <input type="number" name="min_price" class="form-control"
                       min="0" placeholder="0" value="{{ request('min_price') }}">
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold">Harga Maks (Rp)</label>
                <input type="number" name="max_price" class="form-control"
                       min="0" placeholder="200000" value="{{ request('max_price') }}">
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold">Urutkan</label>
                <select name="sort" class="form-select">
                    <option value="terbaru" {{ request('sort', 'terbaru') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="termahal" {{ request('sort') == 'termahal' ? 'selected' : '' }}>Tarif Termahal</option>
                    <option value="termurah" {{ request('sort') == 'termurah' ? 'selected' : '' }}>Tarif Termurah</option>
                    <option value="nama_az" {{ request('sort') == 'nama_az' ? 'selected' : '' }}>Nama A–Z</option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-army">Terapkan</button>
                <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>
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
                            {{ request()->hasAny(['search', 'min_price', 'max_price'])
                                ? 'Tidak ada layanan yang sesuai dengan filter.'
                                : 'Belum ada data layanan.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection