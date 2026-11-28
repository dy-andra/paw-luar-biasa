@extends('layouts.app')

@section('title', 'Profil')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Profil</h1>
    <p class="page-subtitle">Informasi akun dan Batalion Barbershop.</p>
</div>

<div class="row g-4">

    <!-- Informasi Barbershop -->
    <div class="col-lg-5">
        <div class="card p-4 h-100">
            <div class="mb-3">
                <h4 class="fw-bold">Batalion Barbershop</h4>
                <span class="badge bg-dark">Military Inspired Barbershop</span>
            </div>

            <hr>

            <div class="mb-3">
                <small class="text-muted">Alamat</small>
                <p class="fw-semibold mb-0">
                    Puri Beta Center, Larangan, Tangerang
                </p>
            </div>

            <div class="mb-3">
                <small class="text-muted">Jam Operasional</small>
                <p class="fw-semibold mb-0">08.00–20.00 WIB</p>
            </div>

            <div class="mb-3">
                <small class="text-muted">Tahun Berdiri</small>
                <p class="fw-semibold mb-0">2015</p>
            </div>

            <div class="mb-3">
                <small class="text-muted">Jumlah Cabang</small>
                <p class="fw-semibold mb-0">1 Cabang</p>
            </div>

            <div class="mb-3">
                <small class="text-muted">Google Reviews</small>
                <p class="fw-semibold mb-0">181 ulasan</p>
            </div>

            <a href="https://www.google.com/maps/search/?api=1&query=Batalion+Barbershop+Puri+Beta+Center"
               target="_blank" rel="noopener noreferrer"
               class="btn btn-outline-secondary mt-auto">
                Lihat di Google Maps
            </a>
        </div>
    </div>

    <!-- Pengaturan Akun -->
    <div class="col-lg-7">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold mb-3">Informasi Akun</h5>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Role</label>
                    <input type="text" class="form-control"
                           value="{{ ucfirst($user->role) }}" disabled>
                </div>

                <button type="submit" class="btn btn-army">
                    Simpan Profil
                </button>
            </form>
        </div>

        <div class="card p-4">
            <h5 class="fw-bold mb-3">Ganti Password</h5>

            <form action="{{ route('profile.updatePassword') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Saat Ini</label>
                    <input type="password" name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror"
                           required>
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Baru</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           minlength="8" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation"
                           class="form-control" minlength="8" required>
                </div>

                <button type="submit" class="btn btn-army">
                    Ganti Password
                </button>
            </form>
        </div>
    </div>

</div>

@endsection
