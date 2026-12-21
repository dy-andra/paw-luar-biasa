@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Tambah Karyawan</h1>
    <p class="page-subtitle">Buat akun baru untuk capster.</p>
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

    <form action="{{ route('employees.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
            <input type="text" id="name" name="name" maxlength="100"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}"
                   placeholder="Masukkan nama karyawan" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input type="email" id="email" name="email" maxlength="255"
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