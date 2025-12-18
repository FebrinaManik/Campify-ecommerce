{{-- resources/views/company.blade.php --}} 
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Company Profile</title>

  {{-- Font & Icons --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    :root{
      --brand:#6B43BA; --brand-2:#521276; --text:#12141A; --muted:#5E6573;
      --line:#DDE7F4; --bg1:#EAF2FF; --bg2:#F7FBFF;
    }
    *{box-sizing:border-box} html,body{margin:0}
    body{
      font-family:'Poppins',sans-serif;
      color:var(--text);
      background:linear-gradient(180deg,var(--bg1) 0%,var(--bg2) 100%);
    }
    .container{max-width:1160px;margin:0 auto;padding:0 18px}

    /* NAVBAR */
    .nav{
      position:sticky;
      top:0;
      z-index:20;
      background:#fff;
      border-bottom:1px solid var(--line);
    }

    .nav-wrap{
      height:70px;
      display:flex;
      align-items:center;
      gap:24px;
    }

    /* kiri: logo + teks */
    .brand{
      display:flex;
      align-items:center;
      gap:10px;
      text-decoration:none;
    }
    .brand img{height:46px;}
    .brand-title{
      line-height:1;
      font-weight:800;
      color:var(--brand);
    }
    .brand-sub{
      font-weight:600;
      color:var(--brand-2);
      font-size:.78rem;
    }

    /* kanan: menu + icon */
    .nav-right{
      margin-left:auto;
      display:flex;
      align-items:center;
      gap:22px;
    }

    .nav-links{
      display:flex;
      gap:26px;
    }

    .nav-links a{
      position:relative;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding:8px 16px;
      border-radius:999px;
      font-weight:600;
      font-size:.95rem;
      text-decoration:none;
      color:var(--text);
      line-height:1;
      z-index:0;
      transition:
        color .22s ease,
        box-shadow .22s ease,
        transform .22s ease;
    }

    .nav-links a::before{
      content:"";
      position:absolute;
      inset:0;
      border-radius:inherit;
      background:
        radial-gradient(130% 130% at 0% 0%, rgba(189,140,255,.20), transparent 60%);
      opacity:0;
      transform:scale(.92);
      transition:
        opacity .22s ease,
        transform .22s ease,
        background .22s ease;
      z-index:-1;
    }

    .nav-links a.active{
      color:var(--brand);
    }

    .nav-links a:hover{
      color:var(--brand);
      box-shadow:0 10px 26px rgba(16, 23, 71, .16);
      transform:translateY(-1px);
    }

    .nav-links a:hover::before{
      opacity:1;
      transform:scale(1);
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
      border:1.4px solid var(--line);
      background:#fff;
      color:#333;
      text-decoration:none;
    }

    /* Tombol login guest */
    .btn-login{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:8px 14px;
      border-radius:999px;
      border:none;
      background:var(--brand);
      color:#ffffff;
      font-size:.85rem;
      font-weight:600;
      text-decoration:none;
      box-shadow:0 10px 24px rgba(107,67,186,.45);
      cursor:pointer;
      white-space:nowrap;
    }
    .btn-login i{font-size:1rem;}
    .btn-login:hover{
      filter:brightness(1.04);
      box-shadow:0 14px 30px rgba(107,67,186,.55);
      transform:translateY(-1px);
    }

    /* DROPDOWN PROFILE */
    .profile-menu{position:relative;}
    .profile-toggle{cursor:pointer;background:transparent;}

    .profile-pop{
      position:absolute;
      right:0;
      top:calc(100% + 10px);
      width:210px;
      border-radius:18px;
      padding:6px 4px;
      background:linear-gradient(145deg,#F9FAFF,#EEF2FF);
      border:1px solid #E5E7FB;
      box-shadow:0 22px 48px rgba(15,23,42,.18);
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
      color:#111827;
      background:transparent;
      border:none;
      border-radius:12px;
      cursor:pointer;
    }

    .profile-item i{
      font-size:1rem;
      color:#4B5563;
    }

    .profile-item:hover{
      background:rgba(129,140,248,.14);
      color:#111827;
    }

    .profile-item-danger{
      color:#DC2626;
    }

    .profile-item-danger i{
      color:#DC2626;
    }

    .profile-item-danger:hover{
      background:rgba(248,113,113,.12);
    }

    /* ===== POP OUT LOGOUT ===== */
    .logout-backdrop{
      position:fixed;
      inset:0;
      background:rgba(15,23,42,.35);
      display:flex;
      align-items:center;
      justify-content:center;
      z-index:50;
      opacity:0;
      pointer-events:none;
      transition:opacity .18s ease;
    }

    .logout-backdrop.is-open{
      opacity:1;
      pointer-events:auto;
    }

    .logout-dialog{
      width:100%;
      max-width:320px;
      background:#ffffff;
      border-radius:20px;
      padding:18px 18px 14px;
      box-shadow:0 20px 40px rgba(15,23,42,.3);
      text-align:left;
    }

    .logout-dialog h3{
      margin:0 0 6px;
      font-size:1rem;
      font-weight:700;
      color:#111827;
    }

    .logout-dialog p{
      margin:0 0 14px;
      font-size:.85rem;
      color:#6B7280;
    }

    .logout-actions{
      display:flex;
      justify-content:flex-end;
      gap:8px;
    }

    .btn-logout-cancel{
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
      padding:6px 14px;
      font-size:.8rem;
      font-weight:500;
      color:#4B5563;
      cursor:pointer;
    }

    .btn-logout-confirm{
      border-radius:999px;
      border:none;
      padding:6px 14px;
      font-size:.8rem;
      font-weight:600;
      cursor:pointer;
      background:#F97373;
      color:#ffffff;
      box-shadow:0 10px 22px rgba(220,38,38,.45);
      transition:transform .12s ease, box-shadow .12s ease, filter .12s ease;
    }

    .btn-logout-confirm:hover{
      transform:translateY(-1px);
      box-shadow:0 14px 28px rgba(220,38,38,.55);
      filter:brightness(1.02);
    }

    /* HERO */
    .hero{
      padding:36px 0 20px;
    }
    .hero-grid{
      display:grid;
      grid-template-columns:1.1fr .9fr;
      gap:28px;
      align-items:center;
    }
    .h1{
      font-size:2.2rem;
      font-weight:800;
      color:var(--brand);
      margin:.2rem 0 1rem;
    }
    .lead{
      color:var(--muted);
      font-weight:500;
      line-height:1.7;
    }
    .btn-primary{
      margin-top:18px;
      background:var(--brand);
      color:#fff;
      padding:12px 18px;
      border:none;
      border-radius:14px;
      font-weight:700;
      text-decoration:none;
      display:inline-block;
      box-shadow:0 10px 26px rgba(107,67,186,.35);
    }
    .btn-primary:hover{
      filter:brightness(1.04);
      box-shadow:0 14px 32px rgba(107,67,186,.45);
      transform:translateY(-1px);
    }
    .hero-img{
      border-radius:24px;
      overflow:hidden;
      box-shadow:0 18px 40px rgba(0,0,0,.10);
    }
    .hero-img img{width:100%;display:block}

    /* VISI MISI */
    .cards2{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:22px;
    }
    .card{
      background:rgba(255,255,255,.6);
      border:1.5px solid var(--line);
      border-radius:18px;
      padding:18px 20px;
      box-shadow:0 10px 26px rgba(0,0,0,.04);
    }
    .card h4{
      color:var(--brand);
      margin:.2rem 0 .5rem;
      font-weight:800;
    }

    /* SECTION 2: 3 FOTO KIRI + FITUR KANAN */
    .media-feature{
      display:grid;
      grid-template-columns:minmax(0,1.4fr) minmax(0,1.1fr);
      column-gap:18px;
      align-items:stretch;
      margin:26px auto 28px;
    }
    .collage{
      display:grid;
      grid-template-columns:repeat(2,1fr);
      grid-auto-rows:auto;
      gap:10px;
      width:100%;
    }
    .collage-top{
      display:contents;
    }
    .collage img{
      width:100%;
      height:110px;
      object-fit:cover;
      border-radius:16px;
      box-shadow:0 6px 15px rgba(0,0,0,.06);
    }
    .collage > img:last-child{
      grid-column:1 / span 2;
      height:120px;
    }
    .section-title{
      color:var(--brand);
      font-weight:800;
      margin:4px 0 10px;
      text-align:left;
    }
    .feature-right{
      height:100%;
      display:flex;
      flex-direction:column;
    }
    .features-2x2{
      flex:1;
      display:grid;
      grid-template-columns:repeat(2,minmax(0,1fr));
      grid-auto-rows:1fr;
      gap:14px;
    }
    .feature{
      display:flex;
      flex-direction:column;
      justify-content:center;
      padding:14px 16px;
      background:#fff;
      border-radius:18px;
      border:1.2px solid var(--line);
      box-shadow:0 8px 18px rgba(0,0,0,.05);
      text-align:left;
    }
    .feature strong{
      display:block;
      margin-bottom:4px;
      font-size:0.9rem;
    }
    .feature p{
      margin:0;
      font-size:0.84rem;
      color:#606a79;
    }

    /* TEAM */
    .team-title{
      text-align:center;
      color:var(--brand);
      font-weight:800;
      margin:24px 0 22px;
      font-size:1.6rem;
    }

    .team{
      display:flex;
      flex-wrap:wrap;
      justify-content:center;
      gap:24px;
    }

    .team-card{
      position:relative;
      flex:0 0 250px;
      max-width:250px;
      border-radius:26px;
      overflow:hidden;
      background:#fff;
      box-shadow:0 16px 36px rgba(0,0,0,.10);
    }

    .team-card img{
      width:100%;
      height:300px;
      object-fit:cover;
      display:block;
      border-radius:26px;
    }

    .chip-name{
      position:absolute;
      left:50%;
      bottom:18px;
      transform:translateX(-50%);
      background:rgba(0,0,0,.82);
      color:#fff;
      padding:8px 20px 10px;
      border-radius:10px;
      text-align:center;
      min-width:72%;
      font-size:.8rem;
      font-weight:700;
      letter-spacing:.03em;
    }

    .chip-role{
      display:block;
      margin-top:3px;
      font-size:.7rem;
      font-weight:500;
      opacity:.9;
    }

    /* FOOTER */
    footer{
      margin:28px 0 16px;
    }
    .footer-grid{
      display:grid;
      grid-template-columns:2fr 1.6fr 1.6fr 1.2fr;
      gap:18px;
    }
    .f-title{
      font-weight:700;
      margin-bottom:6px;
    }
    .f-list{
      list-style:none;
      padding:0;
      margin:0;
    }
    .f-list li{
      margin:6px 0;
      font-size:.92rem;
      color:#4f5663;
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
      background:#fff;
      border:1.4px solid var(--line);
      text-decoration:none;
      color:#444;
    }
    .copyright{
      display:flex;
      justify-content:space-between;
      font-size:.9rem;
      color:#556;
    }

    /* RESPONSIVE */
    @media (max-width:1000px){
      .hero-grid{grid-template-columns:1fr}
      .media-feature{grid-template-columns:1fr}
      .features-2x2{grid-template-columns:1fr 1fr}
      .footer-grid{grid-template-columns:1fr 1fr}
    }
    @media (max-width:640px){
      .cards2{grid-template-columns:1fr}
      .features-2x2{grid-template-columns:1fr}
      .team{flex-direction:column;align-items:center}
      .team-card{max-width:320px}
      .media-feature{grid-template-columns:1fr}
    }
    @media (max-width:1024px){
      .team-card{
        flex:0 0 220px;
        max-width:220px;
      }
      .team-card img{height:300px;}
    }
    @media (max-width:768px){
      .team{
        gap:18px;
      }
      .team-card{
        flex:0 0 45%;
        max-width:230px;
      }
    }
    @media (max-width:480px){
      .team-card{
        flex:0 0 100%;
        max-width:320px;
      }
      .team-card img{height:280px;}
    }

    .icon-btn{
      width:36px;
      height:36px;
      border-radius:50%;
      display:grid;
      place-items:center;
      border:1.4px solid var(--line);
      background:#fff;
      color:#374151;
      text-decoration:none;
      box-shadow:0 6px 16px rgba(15,23,42,.05);
      position:relative; /* PENTING buat badge */
    }

    /* Badge merah di atas icon keranjang */
    .cart-badge{
      position:absolute;
      top:-4px;
      right:-4px;
      min-width:18px;
      height:18px;
      padding:0 4px;
      border-radius:999px;
      background:#ef4444;
      color:#fff;
      font-size:10px;
      font-weight:600;
      display:flex;
      align-items:center;
      justify-content:center;
      border:2px solid #ffffff; /* biar ada ring putih kayak contoh */
      line-height:1;
    }

  </style>
</head>
<body>

  {{-- NAVBAR --}}
  <header class="nav">
    <div class="container nav-wrap">
      {{-- Kiri: logo + teks --}}
      <a href="{{ route('catalog.user') }}" class="brand">
        <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify">
        <div>
          <div class="brand-title">Campify</div>
          <div class="brand-sub">Where Campus Meets Creativity</div>
        </div>
      </a>

      {{-- Kanan: menu + icon --}}
      <div class="nav-right">
        <nav class="nav-links">
          <a href="{{ route('catalog.user') }}">Beranda</a>
          <a href="{{ route('shop.index') }}">Produk</a>
          <a class="active" href="{{ route('company') }}">Tentang Kami</a>
        </nav>

        <div class="nav-icons">
          @auth
            {{-- Notifikasi --}}
            <a class="icon-btn" href="{{ route('notifications.index') }}">
              <i class="bi bi-bell"></i>
            </a>
          @endauth

          {{-- Keranjang --}}
          @php
            // asumsi: cart pakai relasi user->cartItems
            $cartCount = auth()->check()
                ? auth()->user()->cartItems()->sum('qty') // total item di keranjang
                : 0;
          @endphp

          <a class="icon-btn" href="{{ route('cart.index') }}">
            <i class="bi bi-cart2"></i>
            @if($cartCount > 0)
              <span class="cart-badge">{{ $cartCount }}</span>
            @endif
          </a>


          @auth
            {{-- Profile + dropdown --}}
            <div class="profile-menu">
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

                {{-- >>> FIX DI SINI: pakai class profile-item, bukan dropdown-item <<< --}}
                <a href="{{ route('store.create') }}" class="profile-item">
                  <i class="bi bi-shop"></i>
                  <span>Buka Toko</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                  @csrf
                  <button type="button" class="profile-item profile-item-danger" id="logout-trigger">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                  </button>
                </form>
              </div>
            </div>
          @else
            {{-- Kalau belum login, tombol login yang jelas --}}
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
    {{-- HERO --}}
    <section class="hero" id="beranda">
      <div class="container hero-grid">
        <div>
          <h1 class="h1">Apa itu Campify?</h1>
          <p class="lead">
            Campify adalah platform marketplace berbasis web yang dikembangkan untuk memasarkan produk-produk inovasi karya mahasiswa.
            Campify membantu kreator kampus menjangkau pasar lebih luas dengan proses jual-beli yang aman dan transparan.
          </p>

          @auth
            <a href="{{ route('catalog.user') }}" class="btn-primary">Jelajahi Campify</a>
          @else
            <a href="{{ route('login') }}" class="btn-primary">Login / Register untuk Mulai</a>
          @endauth
        </div>
        <div class="hero-img">
          <img src="{{ asset('images/kotak-foto.png') }}" alt="Keranjang belanja mini di laptop">
        </div>
      </div>
    </section>

    {{-- VISI / MISI --}}
    <section id="tentang" class="container" style="padding-bottom:10px">
      <div class="cards2">
        <div class="card">
          <h4>Visi</h4>
          <p>Menjadi platform marketplace kampus yang inovatif dan terpercaya sebagai wadah pertumbuhan ekonomi kreatif mahasiswa,
            membuka ruang kolaborasi lintas jurusan, dan mendorong produk karya yang berdampak.</p>
        </div>
        <div class="card">
          <h4>Misi</h4>
          <p>Menyediakan ekosistem digital terintegrasi yang mendukung pengembangan brand, pemasaran, dan transaksi produk mahasiswa
            secara mudah, aman, dan transparan—serta memperluas jangkauan ke industri & komunitas.</p>
        </div>
      </div>
    </section>

    {{-- 3 FOTO KIRI + FITUR KANAN --}}
    <section class="container">
      <div class="media-feature">
        {{-- KIRI: 3 FOTO --}}
        <div class="collage">
          <div class="collage-top">
            <img src="{{ asset('images/Foto ke 1.png') }}" alt="Kolase 1">
            <img src="{{ asset('images/Foto ke 2.png') }}" alt="Kolase 2">
          </div>
          <img src="{{ asset('images/Foto ke 3.png') }}" alt="Kolase 3">
        </div>

        {{-- KANAN: FITUR UTAMA --}}
        <div class="feature-right">
          <h3 class="section-title">Fitur Utama</h3>
          <div class="features-2x2">
            <div class="feature">
              <strong>Trust Able</strong>
              <p>Sistem rating & verifikasi menjaga kepercayaan antara penjual dan pembeli.</p>
            </div>
            <div class="feature">
              <strong>Campify Ads</strong>
              <p>Fitur iklan berbayar untuk mendorong penjualan produk unggulan.</p>
            </div>
            <div class="feature">
              <strong>Smart Finder</strong>
              <p>Pencarian pintar & kurasi agar produk relevan cepat ditemukan.</p>
            </div>
            <div class="feature">
              <strong>Campify Chat</strong>
              <p>Obrolan langsung penjual–pembeli untuk tanya jawab dan negosiasi.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- OUR TEAM --}}
    <section class="container">
      <h3 class="team-title">Our Team</h3>

      <div class="team">
        {{-- Wilma --}}
        <div class="team-card">
          <img src="{{ asset('images/Wilma.png') }}" alt="Wilmaya Firmandatiyas">
          <div class="chip-name">
            Wilmayo Firmandatiyas<br>
            <span class="chip-role">Project Manager & Backend Dev</span>
          </div>
        </div>

        {{-- Febrina --}}
        <div class="team-card">
          <img src="{{ asset('images/Febri.png') }}" alt="Febrina Lusianna Manik">
          <div class="chip-name">
            Febrina Lusianna Manik<br>
            <span class="chip-role">Frontend & Backend Dev</span>
          </div>
        </div>

        {{-- Sharon --}}
        <div class="team-card">
          <img src="{{ asset('images/Sharon.png') }}" alt="Sharon Sheilla Shane">
          <div class="chip-name">
            Sharon Sheilla Shane<br>
            <span class="chip-role">UI/UX Designer & System Analyst</span>
          </div>
        </div>

        {{-- Gaby --}}
        <div class="team-card">
          <img src="{{ asset('images/Gaby.png') }}" alt="Gabriella Paulita Morong">
          <div class="chip-name">
            Gabriella Paulita Morong<br>
            <span class="chip-role">UI/UX Designer</span>
          </div>
        </div>

        {{-- Okta --}}
        <div class="team-card">
          <img src="{{ asset('images/Oktavian.png') }}" alt="Oktavian Luthfi Khairan Somali">
          <div class="chip-name">
            Oktavian Luthfi Khairan Somali<br>
            <span class="chip-role">UI/UX Designer</span>
          </div>
        </div>

        {{-- Abbas --}}
        <div class="team-card">
          <img src="{{ asset('images/Abbas.png') }}" alt="Muhammad Jafni Abbas">
          <div class="chip-name">
            Muhammad Jafni Abbas<br>
            <span class="chip-role">Ideation Support</span>
          </div>
        </div>

        {{-- Rafael --}}
        <div class="team-card">
          <img src="{{ asset('images/Rafael.png') }}" alt="Benedictus Rafael">
          <div class="chip-name">
            Benedictus Rafael<br>
            <span class="chip-role">UI/UX Designer</span>
          </div>
        </div>
      </div>
    </section>
  </main>

  {{-- FOOTER --}}
  <footer>
    <div class="container footer-grid">
      <div>
        <div class="brand" style="margin-bottom:6px">
          <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify">
          <div>
            <div class="brand-title">Campify</div>
            <div class="brand-sub">Where Campus Meets Creativity</div>
          </div>
        </div>
      </div>

      <div>
        <div class="f-title">Layanan Pelanggan</div>
        <ul class="f-list">
          <li><a href="#">Bantuan</a></li>
          <li><a href="#">Cara Belanja</a></li>
          <li><a href="#">Kebijakan Pengembalian</a></li>
          <li><a href="#">Syarat & Ketentuan</a></li>
        </ul>
      </div>

      <div>
        <div class="f-title">Jelajah Kampus</div>
        <ul class="f-list">
          <li><a href="#">Produk Terbaru</a></li>
          <li><a href="#">Produk Populer</a></li>
          <li><a href="#">Kategori</a></li>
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
    <div class="container" style="margin-top:14px">
      <div class="copyright">
        <span>© {{ date('Y') }} Campify</span>
        <span>Made with ♥ by Campus Creators</span>
      </div>
    </div>
  </footer>

  {{-- SCRIPT: dropdown profile --}}
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const menus = document.querySelectorAll('.profile-menu');

      menus.forEach(menu => {
        const toggle = menu.querySelector('.profile-toggle');
        if (!toggle) return;

        toggle.addEventListener('click', function (e) {
          e.stopPropagation();
          menu.classList.toggle('is-open');
        });
      });

      // klik di luar -> tutup
      document.addEventListener('click', function () {
        document.querySelectorAll('.profile-menu.is-open')
          .forEach(m => m.classList.remove('is-open'));
      });
    });
  </script>

  {{-- POP OUT KONFIRMASI LOGOUT --}}
  <div class="logout-backdrop" id="logout-modal">
    <div class="logout-dialog">
      <h3>Keluar dari Campify?</h3>
      <p>Yakin mau keluar sekarang?</p>

      <div class="logout-actions">
        <button type="button" class="btn-logout-cancel" id="logout-cancel">
          Tidak
        </button>
        <button type="button" class="btn-logout-confirm" id="logout-confirm">
          Ya, Keluar
        </button>
      </div>
    </div>
  </div>

  {{-- SCRIPT: modal logout --}}
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const trigger = document.getElementById('logout-trigger');
      const modal   = document.getElementById('logout-modal');
      const cancel  = document.getElementById('logout-cancel');
      const confirm = document.getElementById('logout-confirm');
      const form    = document.getElementById('logout-form');

      if (!trigger || !modal || !cancel || !confirm || !form) return;

      trigger.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        modal.classList.add('is-open');
      });

      cancel.addEventListener('click', function () {
        modal.classList.remove('is-open');
      });

      modal.addEventListener('click', function (e) {
        if (e.target === modal) {
          modal.classList.remove('is-open');
        }
      });

      confirm.addEventListener('click', function () {
        form.submit();
      });
    });
  </script>
</body>
</html>
