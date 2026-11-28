<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Batalion Barbershop</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f5f0;
            color: #252820;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #20251e;
        }

        .sidebar .brand {
            border-bottom: 1px solid #41483d;
            padding-bottom: 25px;
            margin-bottom: 20px;
        }

        .sidebar .brand p {
            color: #aeb69f;
            font-size: 12px;
        }

        .sidebar .nav-link {
            color: #e2e6dc;
            border-radius: 7px;
            padding: 11px 13px;
            margin-bottom: 5px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #414b36;
            color: white;
        }

        .nav-label {
            color: #929b87;
            font-size: 11px;
            margin: 22px 12px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .main {
            min-width: 0;
            flex: 1;
        }

        .topbar {
            background-color: white;
            border-bottom: 1px solid #e5e7df;
            min-height: 70px;
        }

        .content {
            padding: 30px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 700;
        }

        .page-subtitle {
            color: #777d70;
            font-size: 14px;
        }

        .card {
            border: 1px solid #e5e7df;
            border-radius: 10px;
        }

        .btn-army {
            background-color: #586747;
            color: white;
        }

        .btn-army:hover {
            background-color: #414b36;
            color: white;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
            }

            .content {
                padding: 20px 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="d-flex flex-column flex-md-row">

    <!-- Sidebar -->
    <aside class="sidebar p-3">
        <div class="brand px-2">
            <h4 class="fw-bold mb-1">BATALION</h4>
            <p class="mb-0">BARBERSHOP MANAGEMENT</p>
        </div>

        <div class="nav-label">Menu Utama</div>

        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('transactions.index') }}" class="nav-link">Transaksi</a>
        </nav>

        @if(auth()->user()->role === 'owner')
            <div class="nav-label">Manajemen</div>

            <nav class="nav flex-column">
                <a href="{{ route('services.index') }}" class="nav-link">Layanan</a>
                <a href="{{ route('products.index') }}" class="nav-link">Produk</a>
                <a href="{{ route('employees.index') }}" class="nav-link">Karyawan</a>
                <a href="{{ route('stock-movements.index') }}" class="nav-link">Pergerakan Stok</a>
                <a href="{{ route('commissions.settings') }}" class="nav-link">Pengaturan Komisi</a>
            </nav>
        @endif

        <div class="nav-label">Lainnya</div>

        <nav class="nav flex-column">
            <a href="{{ route('commissions.index') }}" class="nav-link">Komisi</a>
            <a href="{{ route('reports.index') }}" class="nav-link">Laporan</a>
            <a href="{{ route('profile.index') }}" class="nav-link">Profil</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                Keluar
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="main">

        <header class="topbar d-flex justify-content-between align-items-center px-4">
            <strong>Batalion Barbershop</strong>

            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <span class="text-muted small">
                    ({{ ucfirst(auth()->user()->role) }})
                </span>
            </div>
        </header>

        <section class="content">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </section>
    </main>

</div>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
