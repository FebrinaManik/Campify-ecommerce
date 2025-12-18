{{-- resources/views/catalog/user.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Jelajahi Campify</title>

  {{-- Font & Icons --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    :root{
      --brand:#6B43BA; --brand-2:#521276; --text:#12141A; --muted:#5E6573;
      --line:#DDE7F4; --bg1:#EAF2FF; --bg2:#F7FBFF;
      --yellow:#FFC52F; --green:#5BC27C; --purple:#8D4FFF;
    }
    *{box-sizing:border-box} html,body{margin:0}
    body{
      font-family:'Poppins',sans-serif;
      color:var(--text);
      background:linear-gradient(180deg,var(--bg1) 0%,var(--bg2) 100%);
    }
    .container{max-width:1160px;margin:0 auto;padding:0 18px}

    /* NAVBAR – konsisten dengan company.blade */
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

    .search{
      flex:1;
      display:flex;
      justify-content:center;
    }
    .search form{
      display:flex;
      align-items:center;
      gap:8px;
      background:#fff;
      border:1.6px solid var(--line);
      padding:8px 18px;
      border-radius:999px;
      width:100%;
      max-width:560px;
      box-shadow:0 8px 24px rgba(0,0,0,.04);
    }
    .search i{
      font-size:1rem;
      color:var(--brand-2);
    }
    .search input{
      border:none;
      outline:0;
      width:100%;
      font:inherit;
      color:var(--text);
    }
    .search input::placeholder{
      color:var(--brand-2);
      opacity:.7;
    }

    .nav-right{
      display:flex;
      align-items:center;
      gap:22px;
      margin-left:18px;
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

    /* DROPDOWN PROFILE (sama seperti company) */
    .profile-menu{position:relative;}
    .profile-toggle{cursor:pointer;background:transparent;}
    .profile-pop{
      position:absolute;
      right:0;
      top:calc(100% + 10px);
      width:200px;
      background:#fff;
      border-radius:16px;
      box-shadow:0 18px 40px rgba(15,23,42,.18);
      border:1px solid #E5E7EB;
      padding:6px 0;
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
      padding:8px 14px;
      font-size:.9rem;
      font-weight:500;
      text-decoration:none;
      color:#111827;
      background:transparent;
      border:none;
      cursor:pointer;
    }
    .profile-item i{font-size:1rem;}
    .profile-item:hover{background:#F3F4FF;}
    .profile-item-danger{color:#DC2626;}
    .profile-item-danger:hover{background:#FEF2F2;}

    /* LOGOUT MODAL – sama dengan company */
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

    /* ===== HERO / TOP BANNER (sesuai screenshot) ===== */
    .hero-banner{
      position:relative;
      overflow:hidden;
    }
    .hero-bg{
      width:100%;
      height:260px;
      background:
        linear-gradient(180deg, rgba(0,0,0,.45), rgba(0,0,0,.65)),
        url("{{ asset('images/hero-campus.jpg') }}") center/cover no-repeat;
      display:flex;
      align-items:flex-end;
    }
    .hero-inner{
      max-width:1160px;
      margin:0 auto;
      padding:0 18px 32px;
      color:#fff;
    }
    .hero-lines{
      font-weight:800;
      font-size:1.5rem;
      line-height:1.3;
      text-shadow:0 6px 16px rgba(0,0,0,.6);
    }
    .hero-sub{
      margin-top:8px;
      font-size:.9rem;
      opacity:.92;
    }

    /* ===== CATEGORY STRIP ===== */
    .category-strip{
      background:#FFEFD2;
      padding:18px 0 16px;
      box-shadow:0 4px 10px rgba(0,0,0,.04);
    }
    .category-row{
      display:flex;
      gap:16px;
      overflow-x:auto;
      padding-bottom:4px;
    }
    .cat-card{
      min-width:180px;
      border-radius:18px;
      padding:14px 16px;
      color:#fff;
      font-weight:700;
      font-size:1rem;
      text-decoration:none;
      box-shadow:0 8px 20px rgba(0,0,0,.16);
      display:flex;
      align-items:center;
      justify-content:space-between;
      border:2px solid transparent;
      transition:transform .16s ease, box-shadow .16s ease, border-color .16s ease;
    }
    .cat-card span.label{
      display:block;
      max-width:120px;
    }
    .cat-icon{
      font-size:1.5rem;
      opacity:.9;
    }
    .cat-card.cat-fashion{background:var(--yellow);}
    .cat-card.cat-food{background:var(--green);}
    .cat-card.cat-service{background:var(--purple);}
    .cat-card.active,
    .cat-card:hover{
      transform:translateY(-2px);
      box-shadow:0 12px 26px rgba(0,0,0,.22);
      border-color:#fff;
    }

    /* ===== SECTION: PRODUK UNGGULAN ===== */
    .section{
      padding:26px 0;
    }
    .section-header{
      display:flex;
      justify-content:space-between;
      align-items:flex-end;
      gap:12px;
      margin-bottom:14px;
    }
    .section-title{
      font-size:1.3rem;
      font-weight:800;
      color:#111827;
    }
    .section-sub{
      font-size:.85rem;
      color:#6B7280;
    }
    .section-link{
      font-size:.82rem;
      color:var(--brand-2);
      text-decoration:none;
      font-weight:600;
    }

    .products-grid{
      display:grid;
      grid-template-columns:repeat(5,minmax(0,1fr));
      gap:14px;
    }
    @media (max-width:1024px){
      .products-grid{grid-template-columns:repeat(4,minmax(0,1fr));}
    }
    @media (max-width:768px){
      .products-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
    }
    @media (max-width:480px){
      .products-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
    }

    .product-card{
      border-radius:18px;
      background:#fff;
      border:1px solid #E5E7EB;
      overflow:hidden;
      box-shadow:0 10px 22px rgba(0,0,0,.04);
      display:flex;
      flex-direction:column;
      text-decoration:none;
      color:inherit;
      transition:transform .16s ease, box-shadow .16s ease, border-color .16s ease;
    }
    .product-card:hover{
      transform:translateY(-2px);
      box-shadow:0 14px 30px rgba(0,0,0,.1);
      border-color:var(--brand);
    }
    .product-thumb{
      width:100%;
      height:120px;
      background:#F3F4F6;
      display:flex;
      align-items:center;
      justify-content:center;
      overflow:hidden;
    }
    .product-thumb img{
      width:100%;
      height:100%;
      object-fit:cover;
    }
    .product-body{
      padding:10px 10px 12px;
    }
    .product-name{
      font-size:.8rem;
      font-weight:600;
      margin-bottom:4px;
      min-height:32px;
    }
    .product-store{
      font-size:.72rem;
      color:#6B7280;
      margin-bottom:4px;
    }
    .product-price{
      font-size:.85rem;
      font-weight:700;
      color:var(--brand-2);
    }

    /* ===== SECTION: SHOW YOUR CREATIVITY (ungu) ===== */
    .purple-section{
      background:#7A2F8E;
      color:#fff;
      margin-top:30px;
      padding:26px 0;
    }
    .purple-wrap{
      display:grid;
      grid-template-columns:1.1fr .9fr;
      gap:24px;
      align-items:center;
    }
    .purple-title{
      font-size:1.4rem;
      font-weight:800;
      margin-bottom:10px;
    }
    .purple-text{
      font-size:.9rem;
      line-height:1.6;
      opacity:.94;
    }
    .btn-light{
      display:inline-block;
      margin-top:16px;
      padding:10px 16px;
      border-radius:14px;
      background:#fff;
      color:#7A2F8E;
      text-decoration:none;
      font-size:.85rem;
      font-weight:700;
      box-shadow:0 10px 24px rgba(0,0,0,.25);
    }
    .purple-image{
      border-radius:24px;
      overflow:hidden;
      background:#F9FAFB;
    }
    .purple-image img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
    }

    /* ===== SECTION: LANGKAH-LANGKAH ===== */
    .steps-section{
      background:#F4F7FF;
      padding:32px 0 30px;
    }
    .steps-title{
      text-align:center;
      font-size:1.3rem;
      font-weight:800;
      color:var(--brand-2);
      margin-bottom:8px;
    }
    .steps-sub{
      text-align:center;
      font-size:.88rem;
      color:#6B7280;
      max-width:620px;
      margin:0 auto 24px;
    }
    .steps-grid{
      max-width:900px;
      margin:0 auto;
      display:grid;
      grid-template-columns:repeat(3,minmax(0,1fr));
      gap:20px;
    }
    .step-card{
      background:#fff;
      border-radius:18px;
      padding:16px 14px;
      box-shadow:0 10px 24px rgba(15,23,42,.08);
      text-align:center;
    }
    .step-icon{
      width:40px;
      height:40px;
      border-radius:50%;
      display:flex;
      align-items:center;
      justify-content:center;
      margin:0 auto 8px;
      font-size:1.2rem;
      color:#fff;
      background:var(--brand);
    }
    .step-title{
      font-size:.96rem;
      font-weight:700;
      margin-bottom:4px;
    }
    .step-text{
      font-size:.82rem;
      color:#6B7280;
    }

    /* ===== SECTION: JOIN US ===== */
    .join-section{
      padding:30px 0 28px;
    }
    .join-grid{
      display:grid;
      grid-template-columns:1.1fr .9fr;
      gap:24px;
      align-items:center;
    }
    .join-text-title{
      font-size:1.2rem;
      font-weight:800;
      color:#111827;
      margin-bottom:8px;
    }
    .join-text-body{
      font-size:.9rem;
      color:#4B5563;
      margin-bottom:12px;
    }
    .btn-brand{
      display:inline-block;
      padding:10px 18px;
      border-radius:14px;
      background:var(--brand);
      color:#fff;
      text-decoration:none;
      font-size:.85rem;
      font-weight:700;
      box-shadow:0 10px 24px rgba(107,67,186,.45);
    }
    .join-image{
      border-radius:24px;
      overflow:hidden;
      background:#F9FAFB;
    }
    .join-image img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
    }

    /* FOOTER – sama dengan company.blade */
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
      .purple-wrap,
      .join-grid{
        grid-template-columns:1fr;
      }
      .footer-grid{grid-template-columns:1fr 1fr;}
    }
    @media (max-width:768px){
      .steps-grid{grid-template-columns:1fr;}
    }
    @media (max-width:640px){
      .footer-grid{grid-template-columns:1fr;}
      .copyright{flex-direction:column;gap:6px;}
    }
  </style>
</head>
<body>

  {{-- NAVBAR --}}
  <header class="nav">
    <div class="container nav-wrap">
      {{-- Logo kiri: ke beranda user (catalog) --}}
      <a href="{{ route('catalog.user') }}" class="brand">
        <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify">
        <div>
          <div class="brand-title">Campify</div>
          <div class="brand-sub">Where Campus Meet Creativity</div>
        </div>
      </a>

      {{-- Search ke katalog ini juga --}}
      <div class="search">
        <form action="{{ route('catalog.user') }}">
          <i class="bi bi-search"></i>
          <input
            type="search"
            name="q"
            placeholder="Cari produk, kategori, atau toko"
            value="{{ $q ?? request('q') }}"
          />
        </form>
      </div>

      {{-- Kanan: menu + icon --}}
      <div class="nav-right">
        <nav class="nav-links">
          {{-- Di halaman ini: Beranda = aktif --}}
          <a href="{{ route('catalog.user') }}" class="active">Beranda</a>
          <a href="{{ route('catalog.user') }}#produk-unggulan">Produk</a>
          <a href="{{ route('company') }}#tentang">Tentang Kami</a>
        </nav>

        <div class="nav-icons">
          {{-- Keranjang --}}
          <a class="icon-btn" href="{{ route('cart.index') }}">
            <i class="bi bi-cart2"></i>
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
            <a href="{{ route('login') }}" class="btn-login">
              <i class="bi bi-box-arrow-in-right"></i>
              <span>Login / Register</span>
            </a>
          @endauth
        </div>
      </div>
    </div>
  </header>

  {{-- HERO / TOP BANNER --}}
  <section class="hero-banner">
    <div class="hero-bg">
      <div class="hero-inner">
        <div class="hero-lines">
          Butuh Barang? Mau Jual Cepat?<br>
          Campify Solusinya!
        </div>
        <div class="hero-sub">
          Platform jual-beli aman untuk mahasiswa. Temukan produk inovasi, makanan favorit,
          hingga jasa kreatif buatan komunitas kampus.
        </div>
      </div>
    </div>
  </section>

  {{-- CATEGORY STRIP --}}
  <section class="category-strip">
    <div class="container">
      <div class="category-row">
        @php
          $selected = $selectedCategory ?? request('category');
        @endphp

        <a
          href="{{ route('catalog.user', array_filter(['category' => 'fashion','q' => $q ?? null])) }}"
          class="cat-card cat-fashion {{ $selected === 'fashion' ? 'active' : '' }}"
        >
          <span class="label">Fashion &amp; Stuff</span>
          <span class="cat-icon"><i class="bi bi-bag-fill"></i></span>
        </a>

        <a
          href="{{ route('catalog.user', array_filter(['category' => 'food','q' => $q ?? null])) }}"
          class="cat-card cat-food {{ $selected === 'food' ? 'active' : '' }}"
        >
          <span class="label">Food &amp; Drinks</span>
          <span class="cat-icon"><i class="bi bi-cup-hot-fill"></i></span>
        </a>

        <a
          href="{{ route('catalog.user', array_filter(['category' => 'service','q' => $q ?? null])) }}"
          class="cat-card cat-service {{ $selected === 'service' ? 'active' : '' }}"
        >
          <span class="label">Service &amp; Others</span>
          <span class="cat-icon"><i class="bi bi-tools"></i></span>
        </a>
      </div>
    </div>
  </section>

  <main>
    {{-- PRODUK UNGGULAN --}}
    <section class="section" id="produk-unggulan">
      <div class="container">
        <div class="section-header">
          <div>
            <div class="section-title">Produk Unggulan Kami</div>
            <div class="section-sub">
              Koleksi pilihan dari berbagai toko mahasiswa. Update berkala sesuai penjualan dan rating.
            </div>
          </div>
          <a href="{{ route('catalog.user') }}" class="section-link">
            Lihat semua produk →
          </a>
        </div>

        @if($featuredProducts->isEmpty())
          <p style="font-size:.85rem;color:#6B7280;">
            Belum ada produk unggulan untuk saat ini.
          </p>
        @else
          <div class="products-grid">
            @foreach($featuredProducts as $product)
              <a href="{{ route('shop.show', $product->id) }}" class="product-card">
                <div class="product-thumb">
                  @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                  @else
                    <span style="font-size:.8rem;color:#9CA3AF;">Belum ada foto</span>
                  @endif
                </div>
                <div class="product-body">
                  <div class="product-name" title="{{ $product->name }}">
                    {{ \Illuminate\Support\Str::limit($product->name, 40) }}
                  </div>
                  <div class="product-store">
                    {{ optional($product->store)->name ?? 'Toko Mahasiswa' }}
                  </div>
                  <div class="product-price">
                    Rp {{ number_format($product->price,0,',','.') }}
                  </div>
                </div>
              </a>
            @endforeach
          </div>
        @endif
      </div>
    </section>

    {{-- SECTION UNGU: Show Your Creativity --}}
    <section class="purple-section">
      <div class="container purple-wrap">
        <div>
          <div class="purple-title">
            Show Your Creativity<br>Make It Real With Campify
          </div>
          <p class="purple-text">
            Campify memudahkan mahasiswa Pradita University untuk memasarkan karya kreatif mereka
            dan terhubung langsung dengan komunitas kampus. Bangun brand kamu, kelola toko,
            dan kembangkan bisnismu dengan ekosistem yang aman dan transparan.
          </p>
          <a href="{{ route('company') }}#tentang" class="btn-light">Get to Know Us!</a>
        </div>
        <div class="purple-image">
          <img src="{{ asset('images/catalog-creativity.png') }}" alt="Produk kreatif mahasiswa">
        </div>
      </div>
    </section>

    {{-- LANGKAH-LANGKAH --}}
    <section class="steps-section">
      <div class="container">
        <div class="steps-title">Langkah–Langkah untuk Memulai dengan Campify</div>
        <p class="steps-sub">
          Temukan cara paling mudah untuk mulai memasarkan karya kreatifmu di Campify.
          Kami menyiapkan ekosistem yang simpel, aman, dan nyaman untuk semua mahasiswa Pradita University.
        </p>

        <div class="steps-grid">
          <div class="step-card">
            <div class="step-icon"><i class="bi bi-bag-plus"></i></div>
            <div class="step-title">Create Your Showcase</div>
            <div class="step-text">
              Unggah karya, atur foto, deskripsi, dan harga. Tunjukkan keunikan produkmu di etalase Campify.
            </div>
          </div>

          <div class="step-card">
            <div class="step-icon"><i class="bi bi-people-fill"></i></div>
            <div class="step-title">Connect with Campus Community</div>
            <div class="step-text">
              Terhubung langsung dengan mahasiswa lain, komunitas kampus, dan calon pelanggan potensial.
            </div>
          </div>

          <div class="step-card">
            <div class="step-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="step-title">Grow Your Impact</div>
            <div class="step-text">
              Dapatkan feedback, tingkatkan kualitas produk, dan kembangkan bisnis sampinganmu secara bertahap.
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- JOIN US --}}
    <section class="join-section">
      <div class="container join-grid">
        <div class="join-image">
          <img src="{{ asset('images/catalog-join.png') }}" alt="Mahasiswa membawa paket belanja">
        </div>
        <div>
          <div class="join-text-title">
            Join us and bring your creativity to the next level!
          </div>
          <div class="join-text-body">
            Mulai dari jualan kecil-kecilan hingga membangun brand serius, Campify siap mendampingi perjalananmu.
            Daftarkan tokomu sekarang dan jadikan karya kampusmu punya impact yang lebih luas.
          </div>
          @auth
            <a href="{{ route('store.create') }}" class="btn-brand">Ayo Buka Toko!</a>
          @else
            <a href="{{ route('login') }}" class="btn-brand">Login untuk Mulai Jualan</a>
          @endauth
        </div>
      </div>
    </section>
  </main>

  {{-- FOOTER – sama dengan company.blade --}}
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
          <li><a href="{{ route('catalog.user') }}">Semua Produk</a></li>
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

  {{-- MODAL LOGOUT ELEMENT (diposisikan sebelum script, biar konsisten dengan company) --}}
  <div class="logout-backdrop" id="logout-modal">
    <div class="logout-dialog">
      <h3>Keluar dari Campify?</h3>
      <p>Yakin mau keluar sekarang?</p>

      <div class="logout-actions">
        <button type="button" class="btn-logout-cancel" id="logout-cancel">Tidak</button>
        <button type="button" class="btn-logout-confirm" id="logout-confirm">Ya, Keluar</button>
      </div>
    </div>
  </div>

  {{-- SCRIPT: dropdown profile + logout modal --}}
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // dropdown profile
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

      // modal logout
      const trigger = document.getElementById('logout-trigger');
      const modal   = document.getElementById('logout-modal');
      const cancel  = document.getElementById('logout-cancel');
      const confirm = document.getElementById('logout-confirm');
      const form    = document.getElementById('logout-form');

      if (trigger && modal && cancel && confirm && form) {
        trigger.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          modal.classList.add('is-open');
        });

        cancel.addEventListener('click', function () {
          modal.classList.remove('is-open');
        });

        modal.addEventListener('click', function (e) {
          if (e.target === modal) modal.classList.remove('is-open');
        });

        confirm.addEventListener('click', function () {
          form.submit();
        });
      }
    });
  </script>
</body>
</html>
