{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Campify | Register</title>

    {{-- Google Fonts Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    {{-- Bootstrap Icons (untuk ikon kalender) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        :root{
            --brand-main:#521276;
            --brand-dark:#3B0E81;
            --brand-grad:linear-gradient(90deg,#521276 0%,#490D98 51%,#6B43BA 100%);
            --bg-top:#B0CAFF;
            --bg-bottom:#E6F0FF;
            --text-main:#111827;
            --muted:#6B7280;
            --error:#dc3545;
        }

        /* Global */
        body, input, button, label, p, h1, h2, a {
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--bg-top) 0%, var(--bg-bottom) 100%);
            display: flex;
            flex-direction: column;
        }

        /* Header / Navbar strip */
        .page-header{
            padding: 18px 0 26px;
        }
        .page-header-inner{
            max-width: 1160px;
            margin: 0 auto;
            padding: 0 24px;
            height: 72px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: radial-gradient(circle at 0 0, rgba(255,255,255,.65) 0, transparent 50%),
                        radial-gradient(circle at 100% 0, rgba(147,197,253,.45) 0, transparent 52%),
                        linear-gradient(90deg, #C0D5FF 0%, #B5CCFF 45%, #B0CAFF 100%);
            box-shadow: 0 18px 40px rgba(30,64,175,0.3);
        }

        .navbar-brand-modern{
            display:flex;
            align-items:center;
            gap:.7rem;
            text-decoration:none;
        }
        .navbar-brand-modern img{
            height:46px;
            width:auto;
            display:block;
        }
        .brand-text-main{
            font-weight:800;
            font-size:1.25rem;
            background:var(--brand-grad);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text;
            text-fill-color:transparent;
            line-height:1.1;
        }
        .brand-text-sub{
            font-size:.78rem;
            color:#4B0E8A;
        }

        .btn-login-top{
            background: linear-gradient(135deg,#7C3AED,#521276);
            color:#fff;
            padding:.55rem 1.8rem;
            border-radius:999px;
            font-weight:600;
            font-size:.9rem;
            border:none;
            cursor:pointer;
            text-decoration:none;
            box-shadow:0 14px 30px rgba(82,18,118,.45);
            white-space:nowrap;
            transition:transform .18s ease, box-shadow .18s ease, filter .18s ease;
        }
        .btn-login-top:hover{
            filter:brightness(1.05);
            box-shadow:0 18px 40px rgba(82,18,118,.65);
            color:#fff;
            text-decoration:none;
            transform:translateY(-1px);
        }

        /* Layout utama */
        main.content{
            flex:1;
            display:flex;
            justify-content:center;
            align-items:center;
            max-width:1160px;
            margin:0 auto 3rem;
            gap:3rem;
            padding:0 2rem;
        }

        .register-box{
            background:#fff;
            border-radius:24px;
            padding:2.4rem 3rem;
            box-shadow:0 20px 42px rgba(15,23,42,.12);
            max-width:500px;
            width:100%;
            display:flex;
            flex-direction:column;
            gap:1rem;
            user-select:none;
        }

        .register-heading{
            font-weight:800;
            font-size:1.45rem;
            background:var(--brand-grad);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text;
            text-fill-color:transparent;
            margin-bottom:1.1rem;
            text-align:center;
        }

        /* Form controls umum */
        label{
            font-weight:600;
            font-size:.9rem;
            color:var(--brand-main);
            margin-bottom:.25rem;
        }
        input.form-control{
            border:1.5px solid var(--brand-main);
            border-radius:999px;
            padding:.55rem .85rem;
            font-weight:500;
            font-size:.9rem;
            color:var(--brand-main);
        }
        input.form-control::placeholder{
            color:#a891b3;
            font-weight:400;
        }
        input.form-control:focus{
            box-shadow:0 0 0 .2rem rgba(82,18,118,.18);
            border-color:var(--brand-main);
        }

        .invalid-text{
            color:var(--error);
            font-size:.82rem;
            margin-top:.25rem;
        }

        /* Date field (Tanggal lahir) */
        .date-field{
            position:relative;
            display:flex;
            align-items:center;
        }
        .date-input{
            padding-right:3rem;
        }
        .date-field:focus-within input{
            box-shadow:0 0 0 .22rem rgba(82,18,118,.2);
            border-color:var(--brand-main);
        }

        /* sembunyikan icon native, tapi tetap bisa diklik */
        .date-input::-webkit-calendar-picker-indicator{
            position:absolute;
            inset:0;
            width:100%;
            height:100%;
            opacity:0;
            cursor:pointer;
        }

        .date-ic{
            position:absolute;
            right:10px;
            width:28px;
            height:28px;
            border-radius:999px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:linear-gradient(135deg,#7C3AED,#521276);
            color:#fff;
            font-size:.9rem;
            box-shadow:0 8px 18px rgba(82,18,118,.35);
            pointer-events:none; /* klik tetap ke input / picker native */
        }

        .privacy-note{
            font-size:.78rem;
            color:var(--muted);
            margin-top:4px;
        }

        /* Password input-group supaya tetap pill */
        .input-group>.form-control{
            border-radius:999px 0 0 999px;
            border-right:none;
        }
        .input-group .btn.toggle-password{
            border-radius:0 999px 999px 0;
            border-color:var(--brand-main);
            border-left:none;
            padding:0 .9rem;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#fff;
        }
        .input-group .btn.toggle-password:hover{
            background:#f3e8ff;
        }

        /* Submit button */
        .btn-submit{
            background:linear-gradient(135deg,#7C3AED,#521276);
            color:#fff;
            border-radius:999px;
            padding:.65rem 0;
            font-weight:700;
            font-size:1rem;
            border:none;
            cursor:pointer;
            width:100%;
            transition:background-color .3s ease, transform .18s ease, box-shadow .18s ease;
            margin-top:.3rem;
            box-shadow:0 14px 30px rgba(82,18,118,.45);
        }
        .btn-submit:hover{
            transform:translateY(-1px);
            box-shadow:0 18px 40px rgba(82,18,118,.65);
        }

        /* Right content */
        .right-content{
            color:var(--brand-main);
            display:flex;
            flex-direction:row;
            align-items:center;
            gap:1rem;
        }
        .right-text{max-width:65%;}
        .right-content h2{
            font-weight:700;
            font-size:1.75rem;
            margin-bottom:.5rem;
            color:var(--brand-main);
        }
        .right-content p{
            font-weight:500;
            font-size:1rem;
            color:#000;
            margin-bottom:0;
        }
        .right-icon{height:100px !important;width:auto;}

        /* OTP Popup */
        .verifikasi-popup-background{
            position:fixed;
            inset:0;
            background:rgba(0,0,0,.07);
            z-index:9999;
            display:flex;
            justify-content:center;
            align-items:center;
        }
        .verifikasi-popup{
            background:#fff;
            border-radius:24px;
            padding:2rem 2.5rem;
            width:300px;
            box-shadow:0 10px 30px rgba(102,41,145,.24);
            text-align:center;
            color:var(--brand-main);
        }
        .verifikasi-popup h2{
            font-weight:700;
            font-size:1.25rem;
            margin-bottom:.5rem;
        }
        .verifikasi-popup p{
            font-weight:500;
            font-size:.85rem;
            margin-bottom:.75rem;
        }
        .otp-codes{
            font-size:2.25rem;
            letter-spacing:28px;
            font-weight:900;
            margin-bottom:1.1rem;
            color:#692776;
            user-select:text;
        }
        .small-text{
            font-size:.75rem;
            font-weight:400;
            margin-bottom:1rem;
            color:var(--brand-main);
        }
        .btn-verifikasi{
            background-color:#692776;
            color:#fff;
            font-weight:700;
            border-radius:24px;
            padding:.5rem 1.8rem;
            border:none;
            cursor:pointer;
            font-size:.9rem;
            transition:background-color .3s ease;
        }
        .btn-verifikasi:hover{background-color:#4b1e5a;}

        /* Responsive */
        @media (max-width: 900px){
            .page-header-inner{
                height:auto;
                padding:10px 16px;
                border-radius:18px;
            }
            main.content{
                flex-direction:column;
                gap:2.5rem;
                align-items:center;
                padding:1rem;
            }
            .register-box{
                padding:2rem 1.5rem;
            }
            .right-content{
                text-align:center;
                flex-direction:column;
            }
            .right-text{max-width:100%;}
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <header class="page-header">
        <div class="page-header-inner">
            <a href="{{ url('/') }}" class="navbar-brand-modern" aria-label="Campify Home">
                <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify Logo" />
                <div>
                    <div class="brand-text-main">Campify</div>
                    <div class="brand-text-sub">Explore Creativity</div>
                </div>
            </a>

            <a href="{{ route('login') }}" class="btn-login-top">Login</a>
        </div>
    </header>

    @if (session('status'))
        <div class="container" style="max-width: 500px;">
            <div class="alert alert-success" role="alert">{{ session('status') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="container" style="max-width: 500px;">
            <div class="alert alert-danger" role="alert">
                Terdapat kesalahan pada input. Silakan periksa kembali.
            </div>
        </div>
    @endif

    <main class="content" role="main">
        {{-- Form Registrasi --}}
        <section class="register-box" aria-labelledby="register-heading">
            <h1 id="register-heading" class="register-heading">Mari Bergabung</h1>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Nama Lengkap --}}
                <div class="mb-3">
                    <label for="name">Nama Lengkap</label>
                    <input id="name" name="name" type="text" class="form-control"
                           placeholder="Masukan Namamu" required autofocus autocomplete="name"
                           value="{{ old('name') }}" />
                    @error('name')<div class="invalid-text">{{ $message }}</div>@enderror
                </div>

                {{-- Tanggal Lahir --}}
                <div class="mb-3">
                    <label for="birthdate" class="form-label">Tanggal Lahir</label>

                    <div class="date-field">
                        <input
                            id="birthdate"
                            name="birthdate"
                            type="date"
                            class="form-control date-input"
                            value="{{ old('birthdate') }}"
                            max="{{ now()->format('Y-m-d') }}"
                            placeholder="dd/mm/yyyy"
                            required
                        >
                        <span class="date-ic" aria-hidden="true">
                            <i class="bi bi-calendar3"></i>
                        </span>
                    </div>

                    <small class="privacy-note">
                        Tanggal lahir hanya digunakan untuk verifikasi dan
                        <strong>tidak akan ditampilkan ke publik</strong>.
                    </small>

                    @error('birthdate')
                        <div class="invalid-text">{{ $message }}</div>
                    @enderror
                </div>

                {{-- No. Handphone --}}
                <div class="mb-3">
                    <label for="phone">No. Handphone</label>
                    <input id="phone" name="phone" type="tel" class="form-control"
                           placeholder="Masukan No. Handphone" required autocomplete="tel"
                           value="{{ old('phone') }}" />
                    @error('phone')<div class="invalid-text">{{ $message }}</div>@enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" class="form-control"
                           placeholder="example@gmail.com" required autocomplete="username"
                           value="{{ old('email') }}" />
                    @error('email')<div class="invalid-text">{{ $message }}</div>@enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password">Kata Sandi</label>
                    <div class="input-group">
                        <input id="password" name="password" type="password" class="form-control"
                               placeholder="Minimal 8 karakter" required autocomplete="new-password" />
                        <button type="button" class="btn btn-outline-secondary toggle-password"
                                data-target="#password" aria-label="Tampilkan password">
                            <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-off d-none" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><path d="M2 2l20 20-1.5 1.5-3.1-3.1A13.7 13.7 0 0 1 12 19c-7 0-11-7-11-7a17.6 17.6 0 0 1 5.1-5.5L.5 3.5 2 2zm6.4 6.4A5 5 0 0 0 12 17a5 5 0 0 0 3.6-1.5l-7.2-7.1zM12 5c7 0 11 7 11 7a17.6 17.6 0 0 1-3.6 4.1l-1.5-1.5A13.9 13.9 0 0 0 20.6 12S17 7 12 7c-.9 0-1.8.1-2.6.3L8 6c1.3-.6 2.7-1 4-1z"/></svg>
                        </button>
                    </div>
                    @error('password')<div class="invalid-text">{{ $message }}</div>@enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-2">
                    <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                    <div class="input-group">
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control"
                               placeholder="Ulangi kata sandi" required autocomplete="new-password" />
                        <button type="button" class="btn btn-outline-secondary toggle-password"
                                data-target="#password_confirmation" aria-label="Tampilkan password">
                            <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-off d-none" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><path d="M2 2l20 20-1.5 1.5-3.1-3.1A13.7 13.7 0 0 1 12 19c-7 0-11-7-11-7a17.6 17.6 0 0 1 5.1-5.5L.5 3.5 2 2zm6.4 6.4A5 5 0 0 0 12 17a5 5 0 0 0 3.6-1.5l-7.2-7.1zM12 5c7 0 11 7 11 7a17.6 17.6 0 0 1-3.6 4.1l-1.5-1.5A13.9 13.9 0 0 0 20.6 12S17 7 12 7c-.9 0-1.8.1-2.6.3L8 6c1.3-.6 2.7-1 4-1z"/></svg>
                        </button>
                    </div>
                    @error('password_confirmation')<div class="invalid-text">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn-submit">Selanjutnya</button>
            </form>
        </section>

        {{-- Bagian kanan teks dengan logo --}}
        <section class="right-content" aria-label="Brand message">
            <div class="right-text">
                <h2>Where Campus Meets Creativity</h2>
                <p>Jelajahi, jual, dan dukung produk inovatif karya mahasiswa Pradita University</p>
            </div>
            <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify Icon" class="right-icon" />
        </section>
    </main>

    {{-- Popup verifikasi OTP (opsional) --}}
    @if(!empty($phone))
        <div class="verifikasi-popup-background" role="dialog" aria-modal="true" aria-labelledby="verif-title" tabindex="-1">
            <div class="verifikasi-popup">
                <h2 id="verif-title">Verifikasi Nomor Handphone</h2>
                <p>
                    Kode OTP telah terkirim ke No. Handphone<br/>
                    <strong>{{ function_exists('maskPhoneNumber') ? maskPhoneNumber($phone) : $phone }}</strong>
                </p>
                <div class="otp-codes">- - - - - -</div>
                <p class="small-text">Pesan belum masuk?</p>
                <button type="button" class="btn-verifikasi" onclick="closePopup()">Selanjutnya</button>
            </div>
        </div>
        <script>
            function closePopup(){
                const el = document.querySelector('.verifikasi-popup-background');
                if(el){ el.style.display='none'; }
            }
            document.addEventListener('keydown', e => {
                if(e.key === 'Escape') closePopup();
            });
        </script>
    @endif

    {{-- Bootstrap Bundle JS --}}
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
