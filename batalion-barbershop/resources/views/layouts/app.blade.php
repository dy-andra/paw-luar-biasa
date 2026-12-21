<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Batalion Barbershop</title>
    <link
        rel="icon"
        type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23101411'/%3E%3Ctext x='32' y='45' font-size='42' font-weight='800' text-anchor='middle' fill='%23a8c988' font-family='Arial'%3EB%3C/text%3E%3C/svg%3E"
    >
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-canvas: #f4f6f2;
            --bg-surface: #ffffff;
            --bg-surface-subtle: #f8faf7;
            --bg-sidebar: #101411;
            --bg-sidebar-card: #171c18;
            --border-light: #e3e8df;
            --border-dark: rgba(255, 255, 255, 0.08);
            --text-main: #181d18;
            --text-secondary: #4e574d;
            --text-muted: #6e776d;
            --sidebar-text: #cfd6cc;
            --sidebar-muted: #8c968a;
            --accent-primary: #5e7549;
            --accent-primary-hover: #4b5e39;
            --accent-soft: rgba(145, 178, 114, 0.16);
            --accent-highlight: #a8c988;
        }

        body {
            background-color: var(--bg-canvas);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Sidebar Gelap */
        .sidebar {
            width: 268px;
            min-width: 268px;
            min-height: 100vh;
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-dark);
            color: #f3f6f2;
            display: flex;
            flex-direction: column;
            z-index: 1045;
        }

        .sidebar .brand {
            padding: 20px 18px 16px;
            border-bottom: 1px solid var(--border-dark);
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, rgba(168, 201, 136, 0.22), rgba(124, 150, 101, 0.10));
            border: 1px solid rgba(168, 201, 136, 0.35);
            color: var(--accent-highlight);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            flex-shrink: 0;
        }

        .sidebar .brand h4 {
            color: #ffffff;
            font-size: 15px;
            letter-spacing: 0.06em;
        }

        .sidebar .brand p {
            color: var(--sidebar-muted);
            font-size: 10px;
            letter-spacing: 0.11em;
            font-weight: 600;
        }

        .sidebar-body {
            padding: 14px 12px 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .sidebar-search {
            position: relative;
            margin-bottom: 12px;
        }

        .sidebar-search input {
            width: 100%;
            background-color: var(--bg-sidebar-card);
            border: 1px solid var(--border-dark);
            color: #ffffff;
            border-radius: 9px;
            padding: 8px 12px 8px 34px;
            font-size: 12.5px;
            outline: none;
            transition: border-color 0.15s ease;
        }

        .sidebar-search input::placeholder {
            color: var(--sidebar-muted);
        }

        .sidebar-search input:focus {
            border-color: rgba(168, 201, 136, 0.45);
        }

        .sidebar-search svg {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: var(--sidebar-muted);
            pointer-events: none;
        }

        .nav-label {
            color: var(--sidebar-muted);
            font-size: 10.5px;
            font-weight: 700;
            margin: 16px 10px 7px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .nav-label:first-of-type {
            margin-top: 4px;
        }

        .sidebar .nav-link {
            color: var(--sidebar-text);
            border-radius: 9px;
            padding: 9.5px 12px;
            margin-bottom: 3px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar .nav-link svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            opacity: 0.78;
        }

        .sidebar .nav-link:hover {
            background-color: var(--bg-sidebar-card);
            color: #ffffff;
        }

        .sidebar .nav-link:hover svg {
            opacity: 1;
        }

        .sidebar .nav-link.active {
            background-color: var(--accent-soft);
            color: #ffffff;
            font-weight: 600;
            border: 1px solid rgba(168, 201, 136, 0.24);
        }

        .sidebar .nav-link.active svg {
            color: var(--accent-highlight);
            opacity: 1;
        }

        .sidebar-summary-box {
            margin-top: 16px;
            padding: 14px;
            border-radius: 12px;
            background-color: var(--bg-sidebar-card);
            border: 1px solid var(--border-dark);
        }

        .sidebar-summary-title {
            font-size: 12.5px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .sidebar-summary-text {
            font-size: 11.5px;
            color: var(--sidebar-muted);
            line-height: 1.45;
            margin-bottom: 10px;
        }

        .btn-sidebar-action {
            display: block;
            width: 100%;
            text-align: center;
            background-color: #ffffff;
            color: #101411;
            font-size: 12.5px;
            font-weight: 700;
            border-radius: 8px;
            padding: 7px 10px;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .btn-sidebar-action:hover {
            background-color: #e6ebe4;
            color: #101411;
        }

        .logout-btn {
            color: #e89f9f !important;
        }

        .logout-btn:hover {
            background-color: rgba(220, 53, 69, 0.14) !important;
            color: #ffc4c4 !important;
        }

        /* Topbar & Area Konten Terang Bersih */
        .main {
            min-width: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            background-color: var(--bg-canvas);
        }

        .topbar {
            background-color: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-light);
            min-height: 68px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .topbar-brand {
            color: var(--text-main);
            font-weight: 700;
            font-size: 15px;
        }

        .user-chip {
            background-color: var(--bg-surface-subtle);
            border: 1px solid var(--border-light);
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 13px;
            color: var(--text-main);
        }

        .role-tag {
            background-color: #eef3ea;
            color: var(--accent-primary);
            border: 1px solid #d5e0cb;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
        }

        .content {
            padding: 28px 32px;
            flex: 1;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-main);
            margin-bottom: 4px;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 0;
        }

        /* Kartu & Tabel Terang Modern */
        .card {
            background-color: var(--bg-surface);
            color: var(--text-main);
            border: 1px solid var(--border-light);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(16, 20, 16, 0.04);
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-main);
            --bs-table-border-color: var(--border-light);
            --bs-table-hover-bg: var(--bg-surface-subtle);
            --bs-table-hover-color: var(--text-main);
            margin-bottom: 0;
        }

        .table thead th {
            color: var(--text-muted);
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            background-color: var(--bg-surface-subtle);
            border-bottom-width: 1px;
        }

        .btn-army {
            background-color: var(--accent-primary);
            border-color: var(--accent-primary);
            color: #ffffff;
            font-weight: 600;
            border-radius: 9px;
            padding: 8px 14px;
        }

        .btn-army:hover,
        .btn-army:focus {
            background-color: var(--accent-primary-hover);
            border-color: var(--accent-primary-hover);
            color: #ffffff;
        }

        /* Mobile Drawer */
        .sidebar-backdrop {
            display: none;
        }

        @media (max-width: 767.98px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                height: 100vh;
                overflow-y: auto;
                transform: translateX(-100%);
                transition: transform 0.22s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-backdrop.show {
                display: block;
                position: fixed;
                inset: 0;
                background-color: rgba(0, 0, 0, 0.6);
                z-index: 1040;
            }

            .content {
                padding: 20px 16px;
            }

            .page-title {
                font-size: 21px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div id="sidebarBackdrop" class="sidebar-backdrop" onclick="toggleSidebar(false)"></div>

<div class="d-flex min-vh-100">

    <!-- Sidebar -->
    <aside id="appSidebar" class="sidebar">
        <div class="brand d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <span class="brand-mark">B</span>
                <div>
                    <h4 class="fw-bold mb-0">BATALION</h4>
                    <p class="mb-0">BARBERSHOP MANAGEMENT</p>
                </div>
            </div>

            <button
                type="button"
                class="btn btn-sm text-white d-md-none p-1"
                aria-label="Tutup menu"
                onclick="toggleSidebar(false)"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="sidebar-body">
            <div class="sidebar-search">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" id="sidebarMenuSearch" placeholder="Cari menu..." autocomplete="off">
            </div>

            <div class="nav-label">Menu Utama</div>

            <nav class="nav flex-column sidebar-nav-group">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3m10-11v10a1 1 0 01-1 1h-3m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                    </svg>
                    <span>Transaksi</span>
                </a>
            </nav>

            @if(optional(auth()->user())->role === 'owner')
                <div class="nav-label">Manajemen</div>

                <nav class="nav flex-column sidebar-nav-group">
                    <a href="{{ route('services.index') }}" class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/>
                        </svg>
                        <span>Layanan</span>
                    </a>

                    <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span>Produk</span>
                    </a>

                    <a href="{{ route('employees.index') }}" class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Karyawan</span>
                    </a>

                    <a href="{{ route('stock-movements.index') }}" class="nav-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                        </svg>
                        <span>Pergerakan Stok</span>
                    </a>

                    <a href="{{ route('commissions.settings') }}" class="nav-link {{ request()->routeIs('commissions.settings') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Pengaturan Komisi</span>
                    </a>
                </nav>
            @endif

            <div class="nav-label">Lainnya</div>

            <nav class="nav flex-column sidebar-nav-group">
                <a href="{{ route('commissions.index') }}" class="nav-link {{ request()->routeIs('commissions.index') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Komisi</span>
                </a>

                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Laporan</span>
                </a>

                <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Profil</span>
                </a>
            </nav>

            <div class="sidebar-summary-box">
                <div class="sidebar-summary-title">Catat Transaksi Cepat</div>
                <div class="sidebar-summary-text">Input layanan, produk, dan metode bayar langsung dari layar ini.</div>
                <a href="{{ route('transactions.create') }}" class="btn-sidebar-action">+ Transaksi Baru</a>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="mt-auto pt-3">
                @csrf
                <button type="submit" class="nav-link logout-btn w-100 text-start border-0 bg-transparent">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main">

        <header class="topbar d-flex justify-content-between align-items-center px-3 px-md-4">
            <div class="d-flex align-items-center gap-2">
                <button
                    type="button"
                    class="btn btn-light border d-md-none p-2"
                    aria-label="Buka menu"
                    onclick="toggleSidebar(true)"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <span class="topbar-brand">Batalion Barbershop</span>
            </div>

            @if(auth()->check())
                <div class="user-chip d-flex align-items-center gap-2">
                    <span class="fw-semibold">{{ auth()->user()->name }}</span>
                    <span class="role-tag">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
            @endif
        </header>

        <section class="content">

            @if(session('success'))
                <div class="alert alert-success rounded-3 border-0 shadow-sm mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </section>
    </main>

</div>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
(function () {
    const tabToken = sessionStorage.getItem('batalion_tab_token');

    if (!tabToken) {
        window.location.href = "{{ route('login') }}";
        return;
    }

    const tokenParam = 'tab_token=' + encodeURIComponent(tabToken);

    // Tambahkan token ke seluruh link internal.
    function updateLinks() {
        document.querySelectorAll('a[href]').forEach((link) => {
            const url = new URL(link.href, window.location.origin);

            if (url.origin !== window.location.origin) return;

            url.searchParams.set('tab_token', tabToken);
            link.href = url.toString();
        });
    }

    // Tambahkan token ke seluruh form.
    function updateForms() {
        document.querySelectorAll('form').forEach((form) => {
            let input = form.querySelector('input[name="tab_token"]');

            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'tab_token';
                form.appendChild(input);
            }

            input.value = tabToken;

            const method = (form.method || 'GET').toUpperCase();

            if (method === 'GET') {
                const url = new URL(form.action, window.location.origin);
                url.searchParams.set('tab_token', tabToken);
                form.action = url.toString();
            }
        });
    }

    updateLinks();
    updateForms();

    // Menangani link yang dibuat secara dinamis.
    document.addEventListener('click', function (event) {
        const link = event.target.closest('a[href]');

        if (!link) return;

        const url = new URL(link.href, window.location.origin);

        if (url.origin !== window.location.origin) return;

        url.searchParams.set('tab_token', tabToken);
        link.href = url.toString();
    });

    // Sertakan token untuk request fetch ke API.
    const originalFetch = window.fetch.bind(window);

    window.fetch = function (resource, options = {}) {
        const headers = new Headers(options.headers || {});

        headers.set('X-Tab-Token', tabToken);

        return originalFetch(resource, {
            ...options,
            headers: headers
        });
    };
})();

    function toggleSidebar(open) {
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        if (!sidebar || !backdrop) return;

        if (open) {
            sidebar.classList.add('show');
            backdrop.classList.add('show');
        } else {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        }
    }

    document.querySelectorAll('#appSidebar .nav-link').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 768) {
                toggleSidebar(false);
            }
        });
    });

    const menuSearchInput = document.getElementById('sidebarMenuSearch');
    if (menuSearchInput) {
        menuSearchInput.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            document.querySelectorAll('#appSidebar .nav-link').forEach((link) => {
                if (link.classList.contains('logout-btn')) return;
                const text = link.textContent.trim().toLowerCase();
                link.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
</script>

@stack('scripts')

</body>
</html>