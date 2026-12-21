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

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if(session('temporary_password'))
    <div class="alert alert-success">
        <h6 class="fw-bold">Karyawan berhasil ditambahkan!</h6>
        <p class="mb-1">Password awal untuk {{ session('employee_name') }}:</p>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <code id="temp-password-code" class="fs-5">{{ session('temporary_password') }}</code>
            <button type="button" class="btn btn-sm btn-outline-success"
                    onclick="copyTempPassword()">
                Salin Password
            </button>
            <span id="copy-status" class="small text-success"></span>
        </div>
        <small class="d-block mt-2">
            Simpan dan berikan password ini kepada karyawan. Password hanya ditampilkan sekali.
        </small>
    </div>
@endif

<div class="card p-3">
    <form method="GET" action="{{ route('employees.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-12 col-md-4">
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   class="form-control"
                   placeholder="Cari nama atau email...">
        </div>

        <div class="col-12 col-md-3">
            <select name="role" class="form-select">
                <option value="">Default (Capster)</option>
                <option value="capster" @selected(request('role') === 'capster')>Capster</option>
                <option value="owner" @selected(request('role') === 'owner')>Owner</option>
            </select>
        </div>

        <div class="col-12 col-md-3">
            <select name="sort" class="form-select">
                <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                <option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option>
                <option value="name_asc" @selected(request('sort') === 'name_asc')>Nama (A–Z)</option>
            </select>
        </div>

        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-army">Cari</button>
            @if(request()->filled('q') || request()->filled('role') || request()->filled('sort'))
                <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Karyawan</th>
                    <th>Role</th>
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
                        <td>
                            <span class="badge bg-light text-dark border text-capitalize">
                                {{ $employee->role }}
                            </span>
                        </td>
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
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data karyawan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(session('temporary_password'))
<script>
function copyTempPassword() {
    const text = @js(session('temporary_password'));
    const statusEl = document.getElementById('copy-status');

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(() => {
            if (statusEl) statusEl.textContent = 'Tersalin!';
        }).catch(() => fallbackCopy(text, statusEl));
    } else {
        fallbackCopy(text, statusEl);
    }
}

function fallbackCopy(text, statusEl) {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    try {
        document.execCommand('copy');
        if (statusEl) statusEl.textContent = 'Tersalin!';
    } catch (e) {
        if (statusEl) statusEl.textContent = 'Salin manual.';
    }
    document.body.removeChild(textarea);
}
</script>
@endif

@endsection