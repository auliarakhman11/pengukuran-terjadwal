<!doctype html>
<html lang="id">

<head>
    <title>Login | Aplikasi Pengukuran Terjadwal - Kantah Banjarbaru</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Aplikasi Pengukuran Terjadwal Kantor Pertanahan Kota Banjarbaru">

    <link rel="icon" type="image/png" href="{{ asset('img') }}/Logo_BPN-KemenATR.png" />
    
    <!-- VENDOR CSS -->
    <link rel="stylesheet" href="{{ asset('assets') }}/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/vendor/font-awesome/css/font-awesome.min.css">

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="{{ asset('assets') }}/css/main.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/css/custom-bpn.css">

    <style>
        .auth-bpn-body {
            min-height: 100vh;
            background: linear-gradient(135deg, #071E3D 0%, #0D2D59 50%, #1B4965 100%) !important;
            position: relative;
            overflow-x: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .bg-ambient-gold {
            position: absolute;
            top: -6rem;
            left: -6rem;
            width: 24rem;
            height: 24rem;
            background: rgba(229, 168, 35, 0.12);
            filter: blur(80px);
            border-radius: 50%;
            pointer-events: none;
        }
        .bg-ambient-navy {
            position: absolute;
            bottom: -6rem;
            right: -6rem;
            width: 28rem;
            height: 28rem;
            background: rgba(11, 37, 69, 0.5);
            filter: blur(100px);
            border-radius: 50%;
            pointer-events: none;
        }
        .auth-card-bpn {
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.15);
            width: 100%;
            max-width: 440px;
            padding: 2.25rem;
            position: relative;
            z-index: 10;
        }
        .btn-sso {
            background: linear-gradient(to right, #0B2545, #134074) !important;
            color: #ffffff !important;
            font-weight: 600;
            border: none !important;
            padding: 10px 16px;
            border-radius: 8px;
            transition: all 0.2s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(11, 37, 69, 0.35);
            text-decoration: none !important;
        }
        .btn-sso:hover {
            background: linear-gradient(to right, #071E3D, #0B2545) !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(11, 37, 69, 0.45);
            color: #ffffff !important;
        }
        .divider-text {
            display: flex;
            align-items: center;
            text-align: center;
            color: #8f9baa;
            font-size: 0.75rem;
            font-weight: 600;
            margin: 1.25rem 0;
            text-transform: uppercase;
        }
        .divider-text::before, .divider-text::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }
        .divider-text:not(:empty)::before {
            margin-right: 0.75em;
        }
        .divider-text:not(:empty)::after {
            margin-left: 0.75em;
        }
        .input-group-text {
            background: #f8fafc;
            border-color: #ced4da;
            color: #6c757d;
        }
    </style>
</head>

<body data-theme="light" class="font-nunito auth-bpn-body">
    <!-- Ambient Blur -->
    <div class="bg-ambient-gold"></div>
    <div class="bg-ambient-navy"></div>

    <div class="auth-card-bpn">
        <!-- Logo & Header Identity -->
        <div class="text-center mb-4">
            <div class="mb-3">
                <img src="{{ asset('img') }}/Logo_BPN-KemenATR.png" alt="Logo ATR/BPN" width="76">
            </div>
            <div style="font-size: 10px; color: #C68A1B; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">
                Kementerian ATR / BPN
            </div>
            <h5 class="font-weight-bold mb-1 mt-1" style="color: #0B2545; font-size: 1.15rem;">
                Kantor Pertanahan Kota Banjarbaru
            </h5>
            <span class="badge px-3 py-1" style="background-color: rgba(11, 37, 69, 0.08); color: #0B2545; font-size: 0.75rem; border: 1px solid rgba(11, 37, 69, 0.15); border-radius: 20px;">
                Aplikasi Pengukuran Terjadwal
            </span>
        </div>

        <!-- Flash Session Messages -->
        @if(session('success'))
            <div class="alert alert-success py-2 px-3 mb-3" style="font-size: 0.825rem;" role="alert">
                <i class="fa fa-check-circle mr-1"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger py-2 px-3 mb-3" style="font-size: 0.825rem;" role="alert">
                <i class="fa fa-exclamation-circle mr-1"></i> {{ session('error') }}
            </div>
        @endif

        <!-- SSO Login Button -->
        <a href="{{ route('sso.login') }}" class="btn btn-sso btn-block mb-2">
            <span>Login via Portal SSO</span>
            <i class="fa fa-arrow-right ml-2" style="color: #E5A823;"></i>
        </a>

        <div class="divider-text">
            Atau Login Manual
        </div>

        <!-- Manual Login Form -->
        <form class="form-auth-small" action="{{ route('login') }}" method="post">
            @csrf

            <div class="form-group mb-3">
                <label for="username" style="font-size: 0.75rem; font-weight: 700; color: #0B2545; text-transform: uppercase;">
                    Username
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                    </div>
                    <input type="text" class="form-control" id="username"
                        placeholder="Masukkan Username" value="{{ old('username') }}" name="username"
                        required autofocus>
                </div>
                @error('username')
                    <small class="text-danger mt-1 d-block font-weight-bold">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="password" style="font-size: 0.75rem; font-weight: 700; color: #0B2545; text-transform: uppercase;">
                    Password
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    </div>
                    <input type="password" class="form-control" id="password" placeholder="Masukkan Password"
                        name="password" required>
                </div>
                @error('password')
                    <small class="text-danger mt-1 d-block font-weight-bold">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-block py-2 font-weight-bold" style="border-radius: 8px;">
                Masuk ke Sistem
            </button>
        </form>

        <!-- Footer Info -->
        <div class="text-center mt-4 pt-3 border-top">
            <small class="text-muted" style="font-size: 0.75rem;">
                &copy; {{ date('Y') }} Kantor Pertanahan Kota Banjarbaru
            </small>
        </div>
    </div>
</body>

</html>
