<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Opera Digital - Monitoring Realisasi Anggaran</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #334155;
            position: relative;
            overflow-x: hidden;
        }

        /* SweetAlert2 Toast Customization (Top Right) */
        .swal2-container.swal2-top-end {
            top: 20px !important;
            right: 20px !important;
            z-index: 9999 !important;
        }
        .swal2-popup.swal2-toast {
            background: #ffffff !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12), 0 1px 3px rgba(0, 0, 0, 0.08) !important;
            border-radius: 14px !important;
            padding: 12px 16px !important;
            border: 1px solid #e2e8f0 !important;
            display: flex !important;
            align-items: center !important;
        }
        .swal2-popup.swal2-toast .swal2-title {
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: #1e293b !important;
            margin: 0 !important;
            padding: 0 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .swal2-popup.swal2-toast .swal2-html-container {
            font-size: 13px !important;
            color: #475569 !important;
            margin: 4px 0 0 0 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .swal2-popup.swal2-toast .swal2-icon {
            margin: 0 12px 0 0 !important;
            transform: scale(0.85);
        }
        .swal2-popup.swal2-toast .swal2-timer-progress-bar {
            background: #3b82f6 !important;
        }

        /* Decorative background elements */
        .bg-shape-1 {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.25) 0%, rgba(59, 130, 246, 0) 70%);
            top: -100px;
            left: -100px;
            pointer-events: none;
        }

        .bg-shape-2 {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.25) 0%, rgba(139, 92, 246, 0) 70%);
            bottom: -100px;
            right: -100px;
            pointer-events: none;
        }

        .login-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            width: 100%;
            max-width: 440px;
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        .login-header {
            padding: 36px 36px 20px;
            text-align: center;
        }

        .brand-logo-wrap {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
            margin-bottom: 16px;
        }

        .login-body {
            padding: 10px 36px 36px;
        }

        .form-floating > .form-control {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            padding-left: 44px;
            height: calc(3.2rem + 2px);
        }

        .form-floating > .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.2);
        }

        .form-floating > label {
            padding-left: 44px;
            color: #64748b;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            z-index: 4;
        }

        .form-check-input:checked {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }

        .form-check-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.2);
        }

        .btn-login {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #ffffff;
            border: none;
            padding: 13px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.3px;
            transition: all 0.25s ease;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.45);
            color: #fff;
        }

        .credentials-box {
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 12px;
            color: #475569;
        }
    </style>
</head>
<body>
    <div class="bg-shape-1"></div>
    <div class="bg-shape-2"></div>

    <div class="login-card">
        <div class="login-header">
           
                 <!-- Logo kecil -->
        <div class="text-center mb-3">
            <img src="{{ asset('assets/images/Copilot_20260924_131827.png') }}" 
                 alt="Logo Opera Digital" 
                 class="img-fluid" 
                 style="max-width: 80px;">
        </div>
            
            <h4 class="fw-bold text-dark mb-1">Opera Digital</h4>
            <p class="text-muted small mb-0">Sistem Monitoring Realisasi Anggaran</p>
        </div>

        <div class="login-body">
            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <!-- Email Input -->
                <div class="position-relative mb-3">
                    <i class="fa-regular fa-envelope input-icon"></i>
                    <div class="form-floating">
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', 'admin@opera.digital') }}" placeholder="name@opera.digital" required autofocus>
                        <label for="email">Alamat Email</label>
                    </div>
                </div>

                <!-- Password Input -->
                <div class="position-relative mb-3">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <div class="form-floating">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" value="password" placeholder="Password" required>
                        <label for="password">Kata Sandi</label>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                        <label class="form-check-label small text-muted" for="remember">
                            Ingat Saya
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-login w-100 mb-3">
                    <i class="fa-solid fa-right-to-bracket me-2"></i> Klik Untuk Login
                </button>

                <!-- Demo Credentials Info Box -->
                <!-- <div class="credentials-box mt-3 text-center">
                    <div class="fw-bold mb-1"><i class="fa-solid fa-key text-primary me-1"></i> Akun Demo Default:</div>
                    <div>Email: <code class="text-primary fw-bold">admin@opera.digital</code></div>
                    <div>Password: <code class="text-primary fw-bold">password</code></div>
                </div> -->
            </form>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: @json(session('success'))
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: @json(session('error'))
            });
        @endif

        @if(session('info'))
            Toast.fire({
                icon: 'info',
                title: @json(session('info'))
            });
        @endif

        @if($errors->any())
            Toast.fire({
                icon: 'error',
                html: '<div style="text-align: left; font-size: 13px;">{!! implode("<br>", array_map(function($e) { return "• " . addslashes(e($e)); }, $errors->all())) !!}</div>'
            });
        @endif
    </script>
</body>
</html>
