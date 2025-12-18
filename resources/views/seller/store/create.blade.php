{{-- resources/views/seller/store/create.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Campify | Buka Toko</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Font & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        :root{
            /* Palet: violet–indigo modern */
            --brand:#7C3AED;      /* violet 600 */
            --brand-2:#4C1D95;    /* violet 900 */
            --accent:#F97316;     /* oranye lembut untuk aksen kecil (kalau dibutuhkan) */
            --text:#F9FAFB;
            --muted:#9CA3AF;
            --line:#1F2937;
            --bg-soft:#F3E8FF;    /* violet soft */
        }
        *{box-sizing:border-box;margin:0;padding:0;}
        html,body{height:100%;}
        body{
            font-family:'Poppins',system-ui,-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
            color:var(--text);
            /* BACKGROUND: biru gelap bergradient */
            background:
                radial-gradient(circle at top left,#1E293B 0%,#020617 45%,#020617 100%),
                linear-gradient(145deg,#020617 0%,#020617 40%,#0F172A 100%);
        }
        a{text-decoration:none;color:inherit;}

        .container{max-width:1160px;margin:0 auto;padding:0 18px;}

        /* NAVBAR */
        .nav{
            position:sticky;
            top:0;
            z-index:20;
            background:rgba(15,23,42,.96); /* dark translucent */
            border-bottom:1px solid rgba(148,163,184,.4);
            backdrop-filter:blur(12px);
        }
        .nav-wrap{
            height:70px;
            display:flex;
            align-items:center;
            gap:24px;
            justify-content:space-between;
        }
        .brand{
            display:flex;
            align-items:center;
            gap:10px;
        }
        .brand img{height:46px;}
        .brand-title{
            line-height:1;
            font-weight:800;
            color:#E5E7EB;
            font-size:1.25rem;
        }
        .brand-sub{
            font-weight:600;
            color:#A5B4FC;
            font-size:.78rem;
        }

        .nav-right{
            display:flex;
            align-items:center;
            gap:22px;
            margin-left:auto;
        }

        .nav-icons{
            display:flex;
            align-items:center;
            gap:10px;
        }
        .icon-btn{
            width:36px;
            height:36px;
            border-radius:50%;
            display:grid;
            place-items:center;
            border:1.4px solid rgba(148,163,184,.7);
            background:#020617;
            color:#E5E7EB;
            text-decoration:none;
            box-shadow:0 6px 16px rgba(15,23,42,.6);
            position:relative;
            cursor:pointer;
        }
        .icon-badge{
            position:absolute;
            top:-3px;
            right:-3px;
            min-width:16px;
            height:16px;
            border-radius:999px;
            background:#EF4444;
            color:#fff;
            font-size:.7rem;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:0 4px;
            font-weight:600;
        }
        .btn-login{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:8px 16px;
            border-radius:999px;
            border:none;
            background:linear-gradient(135deg,#6366F1,#7C3AED);
            color:#ffffff;
            font-size:.85rem;
            font-weight:600;
            text-decoration:none;
            box-shadow:0 12px 28px rgba(79,70,229,.7);
            cursor:pointer;
            white-space:nowrap;
            transition:transform .18s ease, box-shadow .18s ease, filter .18s ease;
        }
        .btn-login:hover{
            filter:brightness(1.05);
            box-shadow:0 16px 38px rgba(79,70,229,.9);
            transform:translateY(-1px);
        }

        /* PROFILE DROPDOWN */
        .profile-menu{position:relative;}
        /* HANYA cursor dan background, TANPA border:none supaya style .icon-btn tetap kepakai */
        .profile-toggle{cursor:pointer;background:transparent;}

        .profile-pop{
            position:absolute;
            right:0;
            top:calc(100% + 10px);
            width:210px;
            border-radius:18px;
            padding:6px 4px;
            background:linear-gradient(145deg,#020617,#0B1120);
            border:1px solid rgba(148,163,184,.6);
            box-shadow:0 22px 48px rgba(15,23,42,.9);
            opacity:0;
            transform:translateY(-6px);
            pointer-events:none;
            transition:opacity .18s ease, transform .18s ease;
            z-index:40;
        }
        .profile-menu.is-open .profile-pop{
            opacity:1;
            pointer-events:auto;
            transform:translateY(0);
        }
        .profile-item{
            display:flex;
            align-items:center;
            gap:8px;
            width:100%;
            padding:8px 12px;
            margin:2px 2px;
            font-size:.9rem;
            font-weight:500;
            text-decoration:none;
            color:#E5E7EB;
            background:transparent;
            border:none;
            border-radius:12px;
            cursor:pointer;
        }
        .profile-item i{
            font-size:1rem;
            color:#9CA3AF;
        }
        .profile-item:hover{
            background:rgba(79,70,229,.35);
            color:#F9FAFB;
        }
        .profile-item-danger{
            color:#FCA5A5;
        }
        .profile-item-danger i{
            color:#FCA5A5;
        }
        .profile-item-danger:hover{
            background:rgba(248,113,113,.22);
        }

        /* LAYOUT UTAMA BUKA TOKO */
        main{
            padding:22px 0 32px;
        }
        .open-hero{
            margin-bottom:16px;
        }
        .open-hero-inner{
            border-radius:26px;
            padding:18px 20px;
            background:
                radial-gradient(circle at 0% 0%,rgba(59,130,246,.45) 0%,transparent 55%),
                radial-gradient(circle at 100% 0%,rgba(129,140,248,.45) 0%,transparent 55%),
                linear-gradient(135deg,#020617 0%,#020617 30%,#0F172A 100%);
            border:1px solid rgba(148,163,184,.8);
            box-shadow:0 18px 40px rgba(15,23,42,1);
        }
        .breadcrumb{
            font-size:.78rem;
            color:#9CA3AF;
            margin-bottom:6px;
        }
        .breadcrumb a{color:#9CA3AF;}
        .breadcrumb span.current{color:#E5E7EB;font-weight:500;}

        .open-title{
            font-size:1.5rem;
            font-weight:800;
            color:#F9FAFB;
            margin-bottom:4px;
        }
        .open-sub{
            font-size:.9rem;
            color:#CBD5F5;
            max-width:560px;
        }

        .open-shell{
            border-radius:26px;
            background:linear-gradient(145deg,#020617 0%,#020617 30%,#020617 60%,#020617 100%);
            box-shadow:0 20px 48px rgba(15,23,42,1);
            padding:16px 18px 20px;
            border:1px solid rgba(31,41,55,.9);
        }
        .open-grid{
            display:grid;
            grid-template-columns:minmax(0,1.8fr) minmax(260px,1fr);
            gap:24px;
            align-items:flex-start;
        }
        @media (max-width:880px){
            .open-grid{
                grid-template-columns:1fr;
            }
        }

        .field-group{
            margin-bottom:14px;
        }
        .field-label{
            font-size:.86rem;
            font-weight:600;
            color:#E5E7EB;
            margin-bottom:4px;
        }
        .input-shell{
            border-radius:999px;
            border:1px solid #374151;
            background:#020617;
            padding:9px 14px;
            display:flex;
            align-items:center;
        }
        .input-shell input{
            border:none;
            outline:0;
            width:100%;
            font:inherit;
            font-size:.9rem;
            color:#F9FAFB;
            background:transparent;
        }
        .input-shell input::placeholder{
            color:#6B7280;
        }

        .textarea-shell{
            border-radius:18px;
            border:1px solid #374151;
            background:#020617;
            padding:10px 14px;
        }
        .textarea-shell textarea{
            border:none;
            outline:0;
            width:100%;
            font:inherit;
            font-size:.9rem;
            color:#F9FAFB;
            min-height:120px;
            resize:vertical;
            background:transparent;
        }
        .textarea-shell textarea::placeholder{
            color:#6B7280;
        }

        .file-pill{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:8px 14px;
            border-radius:999px;
            border:1px dashed rgba(129,140,248,.7);
            background:rgba(15,23,42,.9);
            cursor:pointer;
            font-size:.82rem;
            font-weight:500;
            color:#E5E7EB;
            transition:
                background .18s ease,
                box-shadow .18s ease,
                transform .18s ease,
                border-color .18s ease,
                color .18s ease;
        }
        .file-pill i{
            font-size:1rem;
            color:var(--brand);
        }
        .file-pill:hover,
        .file-pill:focus-within{
            background:rgba(30,64,175,.9);
            border-color:#A855F7;
            box-shadow:0 10px 24px rgba(30,64,175,.7);
            transform:translateY(-1px);
            color:#F9FAFB;
        }
        .file-pill:hover i,
        .file-pill:focus-within i{
            color:#C4B5FD;
        }
        .file-pill span.file-name{
            max-width:220px;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }
        .file-input-hidden{
            display:none;
        }

        .error-text{
            margin-top:4px;
            font-size:.78rem;
            color:#FCA5A5;
        }

        .open-footer-note{
            font-size:.78rem;
            color:#9CA3AF;
            margin-top:6px;
        }

        .open-actions{
            margin-top:18px;
            display:flex;
            flex-wrap:wrap;
            gap:10px;
        }
        .btn-primary{
            border:none;
            border-radius:999px;
            padding:9px 18px;
            font-size:.88rem;
            font-weight:600;
            background:linear-gradient(135deg,#1D4ED8,#6366F1);
            color:#fff;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:6px;
            cursor:pointer;
            box-shadow:0 14px 32px rgba(37,99,235,.8);
        }
        .btn-primary:hover{
            filter:brightness(1.05);
            box-shadow:0 18px 38px rgba(37,99,235,1);
        }
        .btn-secondary{
            border-radius:999px;
            border:1px solid #374151;
            padding:8px 16px;
            font-size:.84rem;
            font-weight:600;
            background:#020617;
            color:#E5E7EB;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:6px;
            cursor:pointer;
            text-decoration:none;
        }

        /* LOGO SIDE */
        .logo-card{
            background:#020617;
            border-radius:20px;
            border:1px solid #374151;
            box-shadow:0 16px 40px rgba(15,23,42,1);
            padding:14px 16px 16px;
            text-align:center;
        }
        .logo-title{
            font-size:.9rem;
            font-weight:700;
            margin-bottom:4px;
            color:#E5E7EB;
        }
        .logo-sub{
            font-size:.78rem;
            color:#9CA3AF;
            margin-bottom:12px;
        }
        .logo-preview-wrap{
            width:190px;
            height:190px;
            border-radius:50%;
            margin:0 auto 10px;
            border:2px dashed #4B5563;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#0B1120;
            overflow:hidden;
        }
        .logo-preview-wrap-inner{
            width:100%;
            height:100%;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .logo-preview-wrap img{
            width:100%;
            height:100%;
            object-fit:cover;
            display:block;
        }
        .logo-plus{
            font-size:2.4rem;
            color:#4B5563;
        }
        .logo-hint{
            font-size:.78rem;
            color:#9CA3AF;
        }

        /* FOOTER */
        footer{
            margin-top:32px;
            padding:18px 0 16px;
            border-top:1px solid rgba(30,64,175,.5);
            background:#020617;
        }
        .footer-grid{
            display:grid;
            grid-template-columns:2fr 1.6fr 1.6fr 1.2fr;
            gap:18px;
        }
        .f-title{
            font-weight:700;
            margin-bottom:6px;
            color:#E5E7EB;
        }
        .f-list{
            list-style:none;
            padding:0;
            margin:0;
        }
        .f-list li{
            margin:6px 0;
            font-size:.92rem;
            color:#9CA3AF;
        }
        .f-list a{
            text-decoration:none;
            color:inherit;
        }
        .soc{
            display:flex;
            gap:10px;
            margin-top:8px;
        }
        .soc a{
            width:34px;
            height:34px;
            display:grid;
            place-items:center;
            border-radius:50%;
            background:#020617;
            border:1.4px solid #4B5563;
            text-decoration:none;
            color:#E5E7EB;
        }
        .copyright{
            display:flex;
            justify-content:space-between;
            font-size:.9rem;
            color:#9CA3AF;
            margin-top:14px;
        }

        @media (max-width:880px){
            .footer-grid{grid-template-columns:1fr 1fr;}
        }
        @media (max-width:640px){
            .nav-wrap{gap:12px;}
            .footer-grid{grid-template-columns:1fr;}
            .copyright{flex-direction:column;gap:6px;}
        }
    </style>
</head>
<body>
@php
    $user     = auth()->user();
    $hasStore = $user && $user->store;
@endphp

<header class="nav">
    <div class="container nav-wrap">
        <a href="{{ route('catalog.user') }}" class="brand">
            <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify">
            <div>
                <div class="brand-title">Campify</div>
                <div class="brand-sub">Where Campus Meet Creativity</div>
            </div>
        </a>

        <div class="nav-right">
            <div class="nav-icons">
                <a class="icon-btn" href="{{ route('cart.index') }}">
                    <i class="bi bi-cart2"></i>
                </a>

                @auth
                    <div class="profile-menu">
                        {{-- DIBUAT SAMA DENGAN CART: pakai class icon-btn --}}
                        <button type="button" class="icon-btn profile-toggle">
                            <i class="bi bi-person-circle"></i>
                        </button>

                        <div class="profile-pop">
                            <a href="{{ route('profile.edit') }}" class="profile-item">
                                <i class="bi bi-person"></i>
                                <span>Profile</span>
                            </a>

                            <a href="{{ route('orders.index.buyer') }}" class="profile-item">
                                <i class="bi bi-bag-check"></i>
                                <span>Pesanan saya</span>
                            </a>

                            <a href="{{ route('chat.index.buyer') }}" class="profile-item">
                                <i class="bi bi-chat-dots"></i>
                                <span>Chat</span>
                            </a>

                            @if(! $hasStore)
                                <a href="{{ route('store.create') }}" class="profile-item">
                                    <i class="bi bi-shop"></i>
                                    <span>Buka Toko</span>
                                </a>
                            @else
                                <a href="{{ route('seller.dashboard') }}" class="profile-item">
                                    <i class="bi bi-speedometer2"></i>
                                    <span>Dashboard Seller</span>
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                @csrf
                                <button type="submit" class="profile-item profile-item-danger">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-login">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Login / Register</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>

<main>
    <section class="open-hero">
        <div class="container">
            <div class="open-hero-inner">
                <div class="breadcrumb">
                    <a href="{{ route('catalog.user') }}">Beranda</a>
                    <span> / </span>
                    <span class="current">Buka Toko</span>
                </div>
                <h1 class="open-title">Buka Toko Baru</h1>
                <p class="open-sub">
                    Lengkapi informasi di bawah agar pembeli mudah menemukan dan mengenali tokomu.
                </p>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="open-shell">
                <div class="open-grid">
                    {{-- KIRI: FORM --}}
                    <form action="{{ route('store.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="field-group">
                            <label for="name" class="field-label">Nama Toko</label>
                            <div class="input-shell">
                                <input type="text" id="name" name="name"
                                       value="{{ old('name') }}" placeholder="Contoh: Febrina KNY"
                                       required>
                            </div>
                            @error('name')
                            <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label for="address" class="field-label">Alamat Toko</label>
                            <div class="input-shell">
                                <input type="text" id="address" name="address"
                                       value="{{ old('address') }}"
                                       placeholder="Alamat lengkap atau lokasi di kampus" required>
                            </div>
                            @error('address')
                            <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label for="description" class="field-label">Deskripsi Toko</label>
                            <div class="textarea-shell">
                                <textarea id="description" name="description"
                                          placeholder="Ceritakan jenis produk / jasa, jam operasional, atau info lain yang penting.">{{ old('description') }}</textarea>
                            </div>
                            @error('description')
                            <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <p class="open-footer-note">
                            Dengan membuka toko, kamu setuju dengan ketentuan Campify.
                        </p>

                        <div class="open-actions">
                            <button type="submit" class="btn-primary">
                                <span>Buka Toko Sekarang</span>
                                <i class="bi bi-arrow-right-circle"></i>
                            </button>

                            <a href="{{ route('catalog.user') }}" class="btn-secondary">
                                <i class="bi bi-arrow-left"></i>
                                <span>Batal</span>
                            </a>
                        </div>
                    </form>

                    {{-- KANAN: LOGO --}}
                    <aside class="logo-card">
                        <div class="logo-title">Profil / Logo Toko</div>
                        <div class="logo-sub">Format .jpg, .png · max 2MB</div>

                        <div class="logo-preview-wrap">
                            <div class="logo-preview-wrap-inner" id="logo-preview">
                                <div class="logo-plus">+</div>
                            </div>
                        </div>

                        <label class="file-pill" style="margin-top:4px;">
                            <i class="bi bi-image"></i>
                            <span class="file-name" id="logo-file-name">Pilih logo toko</span>
                            <input type="file" id="logo" name="logo" class="file-input-hidden" accept="image/*">
                        </label>

                        <p class="logo-hint" style="margin-top:8px;">
                            Gunakan logo yang jelas, tidak blur, dan background rapi.
                        </p>

                        @error('logo')
                        <div class="error-text" style="margin-top:6px;">{{ $message }}</div>
                        @enderror
                    </aside>
                </div>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container footer-grid">
        <div>
            <div class="brand" style="margin-bottom:6px">
                <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify">
                <div>
                    <div class="brand-title">Campify</div>
                    <div class="brand-sub">Where Campus Meet Creativity</div>
                </div>
            </div>
        </div>

        <div>
            <div class="f-title">Layanan Pelanggan</div>
            <ul class="f-list">
                <li><a href="#">Bantuan</a></li>
                <li><a href="#">Cara Belanja</a></li>
                <li><a href="#">Kebijakan Pengembalian</a></li>
                <li><a href="#">Syarat &amp; Ketentuan</a></li>
            </ul>
        </div>

        <div>
            <div class="f-title">Jelajah Kampus</div>
            <ul class="f-list">
                <li><a href="{{ route('shop.index') }}">Produk Terbaru</a></li>
                <li><a href="{{ route('shop.index') }}">Produk Populer</a></li>
                <li><a href="{{ route('shop.index') }}">Kategori</a></li>
                <li><a href="{{ route('shop.index') }}">Semua Produk</a></li>
            </ul>
        </div>

        <div>
            <div class="f-title">Kontak Kami</div>
            <ul class="f-list">
                <li>Email: support@campify.id</li>
                <li>WA: 08xx-xxxx-xxxx</li>
            </ul>
            <div class="soc">
                <a href="#"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-tiktok"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>
                <a href="#"><i class="bi bi-twitter-x"></i></a>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright">
            <span>© {{ date('Y') }} Campify</span>
            <span>Made with ♥ by Campus Creators</span>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Dropdown profile
        const menus = document.querySelectorAll('.profile-menu');
        menus.forEach(menu => {
            const toggle = menu.querySelector('.profile-toggle');
            if (!toggle) return;
            toggle.addEventListener('click', function (e) {
                e.stopPropagation();
                menu.classList.toggle('is-open');
            });
        });
        document.addEventListener('click', function () {
            document.querySelectorAll('.profile-menu.is-open')
                .forEach(m => m.classList.remove('is-open'));
        });

        // Logo preview
        const logoInput   = document.getElementById('logo');
        const logoName    = document.getElementById('logo-file-name');
        const logoPreview = document.getElementById('logo-preview');

        if (logoInput && logoPreview && logoName) {
            logoInput.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    logoName.textContent = file.name;

                    const reader = new FileReader();
                    reader.onload = function (e) {
                        logoPreview.innerHTML = '';
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        logoPreview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                } else {
                    logoName.textContent = 'Pilih logo toko';
                    logoPreview.innerHTML = '<div class="logo-plus">+</div>';
                }
            });
        }
    });
</script>
</body>
</html>
