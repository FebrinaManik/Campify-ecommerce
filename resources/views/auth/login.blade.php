{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Campify | Login</title>

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />

    {{-- Bootstrap (untuk grid & utilitas kecil) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        :root{
            --brand-main:#521276;
            --brand-alt:#6B43BA;
            --brand-soft:#F3E8FF;
            --text-main:#111827;
            --text-muted:#6B7280;
            --border-soft:#D1D5DB;
            --bg-page-start:#B0CAFF;
            --bg-page-end:#E6F0FF;
        }

        *{box-sizing:border-box;margin:0;padding:0;}

        body{
            min-height:100vh;
            display:flex;
            flex-direction:column;
            font-family:'Poppins',system-ui,-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
            background:
                radial-gradient(circle at 0 0,rgba(255,255,255,.40) 0,rgba(255,255,255,0) 45%),
                linear-gradient(180deg,var(--bg-page-start) 0%,var(--bg-page-end) 100%);
            color:var(--text-main);
        }

        a{text-decoration:none;color:inherit;}

        .login-shell{
            min-height:100vh;
            display:flex;
            flex-direction:column;
        }

        /* ========== HEADER / NAVBAR ========== */
        .login-header{
            padding:1.25rem 3rem;
        }
        .login-header-inner{
            max-width:1120px;
            margin:0 auto;
            padding:0.75rem 1.5rem;
            border-radius:999px;
            background:
                radial-gradient(circle at 0 0,rgba(255,255,255,.7) 0,rgba(255,255,255,0) 55%),
                linear-gradient(120deg,#BBD2FF 0%,#C4CCFF 30%,#AEC8FF 55%,#BBD2FF 100%);
            box-shadow:0 18px 40px rgba(79,70,229,.35);
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:1rem;
        }

        .brand-wrap{
            display:flex;
            align-items:center;
            gap:.75rem;
        }
        .brand-logo{
            height:54px;
            width:auto;
            display:block;
        }
        .brand-text-main{
            font-weight:800;
            font-size:1.25rem;
            color:#4C1D95;
            line-height:1.1;
        }
        .brand-text-sub{
            font-size:.8rem;
            font-weight:500;
            color:#6B21A8;
        }

        .header-cta{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:.55rem 1.7rem;
            border-radius:999px;
            background:linear-gradient(135deg,#7C3AED,#4C1D95);
            color:#fff;
            font-size:.9rem;
            font-weight:600;
            box-shadow:0 18px 40px rgba(76,29,149,.65);
            border:none;
            cursor:pointer;
            white-space:nowrap;
            transition:transform .18s ease, box-shadow .18s ease, filter .18s ease;
        }
        .header-cta:hover{
            filter:brightness(1.05);
            transform:translateY(-1px);
            box-shadow:0 22px 50px rgba(76,29,149,.8);
            color:#fff;
        }

        /* ========== MAIN LAYOUT ========== */
        .login-main{
            flex:1;
            max-width:1120px;
            margin:0 auto 2.75rem;
            padding:0 1.5rem 0;
            display:grid;
            grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);
            gap:2.75rem;
            align-items:center;
        }

        /* LEFT: CARD FORM */
        .login-card{
            background:#ffffff;
            border-radius:26px;
            padding:2.6rem 2.8rem 2.4rem;
            box-shadow:0 24px 50px rgba(15,23,42,.16);
            border:1px solid rgba(209,213,219,.8);
        }
        .login-heading{
            font-size:1.6rem;
            font-weight:800;
            background:linear-gradient(90deg,var(--brand-main) 0%,#490D98 50%,var(--brand-alt) 100%);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            margin-bottom:1rem;
        }

        label{
            font-weight:600;
            font-size:.9rem;
            color:var(--brand-main);
            margin-bottom:.25rem;
        }

        input.form-control{
            border-radius:14px;
            border:1.6px solid var(--border-soft);
            padding:.55rem .85rem;
            font-size:.9rem;
            font-weight:500;
            color:var(--brand-main);
        }
        input.form-control::placeholder{
            color:#A0AEC0;
            font-weight:400;
        }
        input.form-control:focus{
            border-color:var(--brand-main);
            box-shadow:0 0 0 .18rem rgba(82,18,118,.20);
        }

        .input-group>.form-control{
            border-radius:14px 0 0 14px;
            border-right:none;
        }
        .input-group .toggle-password{
            border-radius:0 14px 14px 0;
            border-left:none;
        }

        .invalid-text{
            color:#dc3545;
            font-size:.82rem;
            margin-top:.25rem;
        }

        .form-options{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:1rem;
            font-size:.85rem;
            font-weight:500;
            color:var(--brand-main);
            margin:.35rem 0 1.1rem;
        }
        .form-check-input{
            width:16px;
            height:16px;
            border-radius:4px;
            border:1.4px solid #9CA3AF;
            cursor:pointer;
        }
        .form-check-input:checked{
            background-color:var(--brand-main);
            border-color:var(--brand-main);
        }
        .form-check-label{
            cursor:pointer;
            color:var(--brand-main);
        }
        .forgot-link{
            color:var(--brand-main);
            text-decoration:none;
            font-weight:600;
        }
        .forgot-link:hover{text-decoration:underline;}

        .btn-login{
            width:100%;
            border:none;
            border-radius:14px;
            padding:.7rem 0;
            background:linear-gradient(135deg,#521276,#6B43BA);
            color:#fff;
            font-weight:700;
            font-size:1rem;
            cursor:pointer;
            transition:background .18s ease, box-shadow .18s ease, transform .18s ease;
            box-shadow:0 18px 38px rgba(82,18,118,.55);
        }
        .btn-login:hover{
            background:linear-gradient(135deg,#3B0E81,#521276);
            transform:translateY(-1px);
            box-shadow:0 22px 48px rgba(82,18,118,.7);
        }

        .divider{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:.75rem;
            font-size:.9rem;
            color:#7f7a9e;
            font-weight:600;
            margin:1.5rem 0 1.1rem;
        }
        .divider::before,
        .divider::after{
            content:"";
            flex:1;
            border-bottom:1px solid #D1D5DB;
        }

        .btn-google{
            width:100%;
            border-radius:14px;
            border:1.6px solid var(--brand-main);
            padding:.5rem .9rem;
            display:inline-flex;
            justify-content:center;
            align-items:center;
            gap:.65rem;
            font-size:.9rem;
            font-weight:600;
            background:#fff;
            color:var(--brand-main);
            transition:background .18s ease,color .18s ease,border-color .18s ease;
            text-decoration:none;
        }
        .btn-google:hover{
            background:var(--brand-soft);
            border-color:#3B0E81;
            color:#3B0E81;
        }

        :root{ --google-badge-size: 20px; }
        .g-badge{
            width:var(--google-badge-size);
            height:var(--google-badge-size);
            border-radius:50%;
            background:#fff;
            border:1px solid rgba(0,0,0,.12);
            display:inline-flex;
            align-items:center;
            justify-content:center;
            flex:0 0 var(--google-badge-size);
        }
        .g-logo{
            width:calc(var(--google-badge-size) - 4px);
            height:calc(var(--google-badge-size) - 4px);
            display:block;
        }

        .login-bottom-text{
            margin-top:.85rem;
            font-size:.9rem;
            text-align:center;
            color:var(--text-muted);
        }
        .login-bottom-text a{
            color:var(--brand-main);
            font-weight:600;
        }

        /* ========== RIGHT: BRAND TEXT ONLY ========== */
        .right-content{
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:flex-start;
            gap:1.2rem;
            color:var(--brand-main);
        }

        .right-text h2{
            font-size:1.9rem;
            line-height:1.25;
            font-weight:800;
            margin-bottom:.5rem;
            color:#4C1D95;
        }
        .right-text p{
            font-size:.95rem;
            line-height:1.6;
            color:#111827;
            max-width:360px;
        }

        /* ALERT WRAPPER */
        .alert-wrapper{
            max-width:500px;
            margin:0 auto 1rem;
        }

        @media (max-width:992px){
            .login-header{padding:1.1rem 1.25rem;}
            .login-header-inner{
                padding:.7rem 1.1rem;
            }
            .login-main{
                grid-template-columns:1fr;
                gap:2rem;
                margin-top:.5rem;
            }
            .right-content{
                align-items:center;
                text-align:center;
            }
            .right-text p{max-width:none;}
        }

        @media (max-width:576px){
            .login-header-inner{
                flex-direction:column;
                align-items:flex-start;
                gap:.55rem;
            }
            .login-card{
                padding:2.1rem 1.5rem 2rem;
            }
        }
    </style>
</head>
<body>
<div class="login-shell">

    {{-- HEADER --}}
    <header class="login-header">
        <div class="login-header-inner">
            <a href="{{ url('/') }}" class="brand-wrap" aria-label="Campify Home">
                <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify Logo" class="brand-logo">
                <div>
                    <div class="brand-text-main">Campify</div>
                    <div class="brand-text-sub">Explore Creativity</div>
                </div>
            </a>

            <a href="{{ route('register') }}" class="header-cta">Daftar</a>
        </div>
    </header>

    {{-- ALERT STATUS / ERROR GLOBAL --}}
    @if (session('status'))
        <div class="alert-wrapper">
            <div class="alert alert-success mb-2" role="alert">
                {{ session('status') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-wrapper">
            <div class="alert alert-danger mb-2" role="alert">
                {{ __('Terdapat kesalahan pada input. Silakan periksa kembali.') }}
            </div>
        </div>
    @endif

    {{-- MAIN CONTENT --}}
    <main class="login-main" role="main">
        {{-- LEFT: FORM --}}
        <section class="login-card" aria-labelledby="login-heading">
            <h1 id="login-heading" class="login-heading">
                Hai! Selamat <br> Datang Kembali
            </h1>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email">Email</label>
                    <input id="email"
                           name="email"
                           type="email"
                           class="form-control"
                           placeholder="example@gmail.com"
                           required
                           autofocus
                           autocomplete="username"
                           value="{{ old('email') }}" />
                    @error('email')
                        <div class="invalid-text">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-2">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <input id="password"
                               name="password"
                               type="password"
                               class="form-control"
                               placeholder="Insert your Password"
                               required
                               autocomplete="current-password" />
                        <button type="button"
                                class="btn btn-outline-secondary toggle-password"
                                data-target="#password"
                                aria-label="Tampilkan password">
                            <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-off d-none" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><path d="M2 2l20 20-1.5 1.5-3.1-3.1A13.7 13.7 0 0 1 12 19c-7 0-11-7-11-7a17.6 17.6 0 0 1 5.1-5.5L.5 3.5 2 2zm6.4 6.4A5 5 0 0 0 12 17a5 5 0 0 0 3.6-1.5l-7.2-7.1zM12 5c7 0 11 7 11 7a17.6 17.6 0 0 1-3.6 4.1l-1.5-1.5A13.9 13.9 0 0 0 20.6 12S17 7 12 7c-.9 0-1.8.1-2.6.3L8 6c1.3-.6 2.7-1 4-1z"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-text">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Remember + Forgot --}}
                <div class="form-options mb-3">
                    <div class="form-check d-flex align-items-center gap-1">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input" />
                        <label for="remember" class="form-check-label">Ingat Saya</label>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>

                {{-- Button Masuk --}}
                <button type="submit" class="btn-login">Masuk</button>

                {{-- Divider --}}
                <div class="divider">Atau</div>

                {{-- Google Sign-in --}}
                <a class="btn-google" href="{{ route('auth.google.redirect') }}">
                    <span class="g-badge" aria-hidden="true">
                        <svg class="g-logo" viewBox="0 0 533.5 544.3" role="img" focusable="false" aria-hidden="true">
                            <path fill="#4285F4" d="M533.5 278.4c0-18.5-1.6-36.3-4.7-53.6H272v101.5h146.9c-6.3 34-25 62.9-53.3 82.2v68h86.1c50.3-46.4 81.8-114.8 81.8-198.1z"/>
                            <path fill="#34A853" d="M272 544.3c72.3 0 132.9-23.9 177.2-64.8l-86.1-68c-23.9 16-54.4 25.5-91.1 25.5-69.9 0-129.2-47.2-150.4-110.5H33.6v69.7C77.7 488.7 168.2 544.3 272 544.3z"/>
                            <path fill="#FBBC04" d="M121.6 326.5c-10-29.9-10-62.1 0-92l.1-.4V164.4H33.6c-33.8 67.6-33.8 148.2 0 215.8l88-53.7z"/>
                            <path fill="#EA4335" d="M272 107.7c39.3-.6 77.1 13.8 106.2 40.7l79.3-79.3C402.7 24 340.7 0 272 0 168.2 0 77.7 55.6 33.6 139l88 69.6C142.7 154.9 202 107.7 272 107.7z"/>
                        </svg>
                    </span>
                    <span>Sign in with Google</span>
                </a>

                <div class="login-bottom-text">
                    Tidak memiliki akun?
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>
            </form>
        </section>

        {{-- RIGHT: BRAND TEXT ONLY --}}
        <section class="right-content" aria-label="Brand message">
            <div class="right-text">
                <h2>Where Campus Meets Creativity</h2>
                <p>
                    Jelajahi, jual, dan dukung produk inovatif karya mahasiswa Pradita University
                    dalam satu ekosistem digital.
                </p>
            </div>
        </section>
    </main>
</div>

{{-- Bootstrap Bundle --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

{{-- Toggle eye password --}}
<script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.toggle-password');
        if (!btn) return;

        const input = document.querySelector(btn.dataset.target);
        if (!input) return;

        const showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        btn.setAttribute('aria-label', showing ? 'Tampilkan password' : 'Sembunyikan password');

        const eye = btn.querySelector('.icon-eye');
        const eyeOff = btn.querySelector('.icon-eye-off');
        if (eye && eyeOff) {
            eye.classList.toggle('d-none', !showing);
            eyeOff.classList.toggle('d-none', showing);
        }
    });
</script>
</body>
</html>
