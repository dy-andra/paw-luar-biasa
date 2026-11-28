@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Tambah Karyawan</h1>
    <p class="page-subtitle">Buat akun baru untuk capster.</p>
</div>

<div class="card p-4">
    <form action="{{ route('employees.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap</label>
            <input type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}"
                   placeholder="Masukkan nama karyawan" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   placeholder="nama@email.com" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="alert alert-info small">
            Sistem akan membuat password awal secara otomatis setelah akun berhasil disimpan.
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-army">Buat Akun</button>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
