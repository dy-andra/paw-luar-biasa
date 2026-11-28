@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title">Detail Karyawan</h1>
        <p class="page-subtitle mb-0">Informasi akun capster.</p>
    </div>

    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<div class="card p-4">

    <div class="mb-4">
        <p class="text-muted small mb-1">Nama Lengkap</p>
        <h4 class="fw-bold">{{ $employee->name }}</h4>
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Email</p>
        <p class="mb-0">{{ $employee->email }}</p>
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Role</p>
        <span class="badge bg-dark">{{ ucfirst($employee->role) }}</span>
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Status Akun</p>
        @if($employee->is_active)
            <span class="badge bg-success">Aktif</span>
        @else
            <span class="badge bg-secondary">Nonaktif</span>
        @endif
    </div>

    <div class="mb-4">
        <p class="text-muted small mb-1">Tanggal Dibuat</p>
        <p class="mb-0">{{ $employee->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <div>
        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-army">
            Edit Karyawan
        </a>
    </div>

</div>

@endsection
