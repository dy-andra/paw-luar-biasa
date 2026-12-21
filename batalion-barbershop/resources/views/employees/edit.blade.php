@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Edit Karyawan</h1>
    <p class="page-subtitle">Perbarui informasi akun capster.</p>
</div>

<div class="card p-4">
    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
            <input type="text" id="name" name="name" maxlength="100"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $employee->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input type="email" id="email" name="email" maxlength="255"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $employee->email) }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="is_active" class="form-label fw-semibold">Status Akun</label>
            <select id="is_active" name="is_active"
                    class="form-select @error('is_active') is-invalid @enderror" required>
                <option value="1" {{ (string) old('is_active', $employee->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="0" {{ (string) old('is_active', $employee->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
            @error('is_active')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-army">Simpan Perubahan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection