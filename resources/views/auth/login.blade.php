<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Katalog ATK | BTN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 col-sm-10">

                <div class="login-card card">
                    <!-- Header with BTN Logo -->
                    <div class="card-header-btn">
                        <div class="btn-logo">
                            <img src="{{ asset('image/logoBTN.png') }}" alt="Logo BTN"
                                style="height: 60px; object-fit: contain;">
                        </div>
                        <div class="divider-line"></div>
                        <p class="text-muted mb-0 mt-3" style="font-size:0.82rem;">
                            Sistem E-Katalog Alat Tulis Kantor
                        </p>
                    </div>

                    <!-- Form -->
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger py-2 mb-3" style="font-size:0.875rem;">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                    <input type="text" name="username" class="form-control"
                                        value="{{ old('username') }}" placeholder="Masukkan username" required
                                        autofocus>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="password" class="form-control"
                                        placeholder="Masukkan password" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-login w-100">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                            </button>

                        </form>
                    </div>
                </div>

                <p class="footer-text">
                    &copy; {{ date('Y') }} PT Bank Tabungan Negara (Persero) Tbk
                </p>

            </div>
        </div>
    </div>
</body>

</html>