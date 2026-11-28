@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Edit Karyawan</h1>
    <p class="page-subtitle">Perbarui informasi akun capster.</p>
</div>

<div class="card p-4">
    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap</label>
            <input type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $employee->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $employee->email) }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Status Akun</label>
            <select name="is_active" class="form-select" required>
                <option value="1" {{ old('is_active', $employee->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="0" {{ old('is_active', $employee->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-army">Simpan Perubahan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
