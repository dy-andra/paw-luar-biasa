<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Batalion Barbershop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #20251e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 12px;
        }

        .brand {
            color: #586747;
            letter-spacing: 2px;
        }

        .btn-army {
            background: #586747;
            color: white;
        }

        .btn-army:hover {
            background: #414b36;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-card shadow">

    <div class="text-center mb-4">
        <h2 class="brand fw-bold">BATALION</h2>
        <p class="text-muted small">BARBERSHOP MANAGEMENT SYSTEM</p>
        <hr>
        <h5 class="fw-bold mt-4">Selamat Datang</h5>
        <p class="text-muted small">Silakan login ke akun Anda</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST" id="loginForm">
        @csrf

        <input type="hidden" name="tab_token" id="tab_token">

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                required
                autofocus
            >
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Masukkan password"
                required
            >
        </div>

        <div class="form-check mb-4">
            <input
                type="checkbox"
                name="remember"
                id="remember"
                class="form-check-input"
                value="1"
            >
            <label for="remember" class="form-check-label small">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-army w-100 py-2">
            Login
        </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        &copy; {{ date('Y') }} Batalion Barbershop
    </p>

</div>

<script>
    const storageKey = 'batalion_tab_token';

    let tabToken = sessionStorage.getItem(storageKey);

    if (!tabToken) {
        tabToken = crypto.randomUUID();
        sessionStorage.setItem(storageKey, tabToken);
    }

    document.getElementById('tab_token').value = tabToken;

    document.getElementById('loginForm').action =
        "{{ route('login.process') }}" +
        "?tab_token=" + encodeURIComponent(tabToken);

    
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');

    [emailInput, passwordInput].forEach(input => {
        input.addEventListener('invalid', function () {
            if (this.validity.valueMissing) {
                this.setCustomValidity(
                    this.name === 'email'
                        ? 'Email wajib diisi.'
                        : 'Password wajib diisi.'
                );
            } else if (this.validity.typeMismatch) {
                this.setCustomValidity('Masukkan format email yang valid.');
            }
        });

        input.addEventListener('input', function () {
            this.setCustomValidity('');
        });
    });
</script>

</body>
</html>
