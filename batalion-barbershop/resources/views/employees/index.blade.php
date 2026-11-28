@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title">Data Karyawan</h1>
        <p class="page-subtitle mb-0">Kelola akun capster Batalion Barbershop.</p>
    </div>

    <a href="{{ route('employees.create') }}" class="btn btn-army">
        + Tambah Karyawan
    </a>
</div>

@if(session('temporary_password'))
    <div class="alert alert-success">
        <h6 class="fw-bold">Karyawan berhasil ditambahkan!</h6>
        <p class="mb-1">Password awal untuk {{ session('employee_name') }}:</p>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <code class="fs-5">{{ session('temporary_password') }}</code>
            <button type="button" class="btn btn-sm btn-outline-success"
                onclick="navigator.clipboard.writeText(@js(session('temporary_password')))">
                Salin Password
            </button>
        </div>
        <small class="d-block mt-2">
            Simpan dan berikan password ini kepada karyawan. Password hanya ditampilkan sekali.
        </small>
    </div>
@endif

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Karyawan</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($employees as $employee)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $employee->name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>
                            @if($employee->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('employees.show', $employee->id) }}"
                               class="btn btn-sm btn-outline-secondary">Detail</a>

                            <a href="{{ route('employees.edit', $employee->id) }}"
                               class="btn btn-sm btn-outline-primary">Edit</a>

                            <form action="{{ route('employees.destroy', $employee->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menonaktifkan/menghapus akun karyawan ini?')">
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
                            Belum ada data karyawan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
