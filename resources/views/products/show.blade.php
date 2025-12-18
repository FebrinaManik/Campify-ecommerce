{{-- resources/views/products/show.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Detail Produk</title>

  {{-- CSRF (kalau nanti butuh) --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- Font & Icons --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    :root{
      --brand:#6B43BA; --brand-2:#521276; --text:#0F172A; --muted:#6B7280;
      --line:#DDE7F4; --bg1:#EAF2FF; --bg2:#F7FBFF;
      --yellow:#FACC15; --green:#22C55E; --purple:#8B5CF6;
      --danger:#EF4444;
    }
    *{box-sizing:border-box}
    html,body{margin:0}
    body{
      font-family:'Poppins',sans-serif;
      color:var(--text);
      background:radial-gradient(circle at top left,#EEF2FF 0%,#F9FAFB 40%,#FFFFFF 100%);
    }
    .container{max-width:1160px;margin:0 auto;padding:0 18px}
    a{text-decoration:none;color:inherit}

    /* NAVBAR */
    .nav{
      position:sticky;
      top:0;
      z-index:20;
      background:rgba(255,255,255,.96);
      border-bottom:1px solid var(--line);
      backdrop-filter:blur(12px);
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
      font-size:1.25rem;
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
      max-width:520px;
      box-shadow:0 10px 30px rgba(15,23,42,.06);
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
      color:var(--muted);
      opacity:.85;
    }

    .nav-right{
      display:flex;
      align-items:center;
      gap:22px;
      margin-left:18px;
    }
    .nav-links{
      display:flex;
      gap:20px;
    }
    .nav-links a{
      position:relative;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding:8px 14px;
      border-radius:999px;
      font-weight:600;
      font-size:.9rem;
      text-decoration:none;
      color:var(--muted);
      line-height:1;
      z-index:0;
      transition:color .2s ease,box-shadow .2s ease,transform .2s ease;
    }
    .nav-links a::before{
      content:"";
      position:absolute;
      inset:0;
      border-radius:inherit;
      background:radial-gradient(150% 150% at 0 0, rgba(189,140,255,.24), transparent 60%);
      opacity:0;
      transform:scale(.9);
      transition:opacity .2s ease, transform .2s ease;
      z-index:-1;
    }
    .nav-links a.active{
      color:var(--brand);
    }
    .nav-links a:hover{
      color:var(--brand);
      box-shadow:0 8px 20px rgba(15,23,42,.12);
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
      color:#374151;
      text-decoration:none;
      box-shadow:0 6px 16px rgba(15,23,42,.05);
      position:relative;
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
      background:var(--brand);
      color:#ffffff;
      font-size:.85rem;
      font-weight:600;
      text-decoration:none;
      box-shadow:0 12px 28px rgba(107,67,186,.5);
      cursor:pointer;
      white-space:nowrap;
      transition:transform .18s ease, box-shadow .18s ease, filter .18s ease;
    }
    .btn-login:hover{
      filter:brightness(1.05);
      box-shadow:0 16px 38px rgba(107,67,186,.6);
      transform:translateY(-1px);
    }

    /* PROFILE DROPDOWN */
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

    /* LOGOUT MODAL (sama kayak cart) */
    .logout-backdrop{
      position:fixed;
      inset:0;
      background:rgba(15,23,42,.4);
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
      border-radius:22px;
      padding:18px 18px 14px;
      box-shadow:0 24px 50px rgba(15,23,42,.35);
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
      box-shadow:0 12px 26px rgba(220,38,38,.55);
    }

    /* HERO / BREADCRUMB */
    .product-hero{
      padding:20px 0 8px;
    }
    .breadcrumb{
      font-size:.78rem;
      color:#9CA3AF;
      margin-bottom:6px;
    }
    .breadcrumb a{color:#9CA3AF;}
    .breadcrumb span.current{color:#6B7280;font-weight:500;}

    /* PRODUCT DETAIL CARD */
    .product-main{
      padding:12px 0 30px;
    }
    .product-shell{
      border-radius:26px;
      background:linear-gradient(145deg,#F9FAFF 0%,#FFFFFF 45%,#EEF2FF 100%);
      box-shadow:0 20px 48px rgba(15,23,42,.08);
      padding:16px 18px 18px;
    }
    .product-layout{
      display:grid;
      grid-template-columns:minmax(0,1.2fr) minmax(0,1.6fr);
      gap:18px;
      align-items:flex-start;
    }
    @media (max-width:880px){
      .product-layout{
        grid-template-columns:1fr;
      }
    }

    .product-image-card{
      background:#FFFFFF;
      border-radius:20px;
      border:1px solid #E5E7EB;
      box-shadow:0 16px 40px rgba(15,23,42,.07);
      padding:12px;
    }
    .product-image-wrap{
      border-radius:18px;
      overflow:hidden;
      background:#F3F4F6;
      min-height:260px;
      display:flex;
      align-items:center;
      justify-content:center;
    }
    .product-image-wrap img{
      width:100%;
      height:100%;
      max-height:420px;
      object-fit:cover;
      display:block;
    }
    .product-image-empty{
      width:100%;
      min-height:260px;
      display:flex;
      flex-direction:column;
      align-items:center;
      justify-content:center;
      gap:6px;
      color:#9CA3AF;
      font-size:.85rem;
    }
    .product-image-empty i{
      font-size:2rem;
    }

    .product-info-card{
      background:#FFFFFF;
      border-radius:20px;
      border:1px solid #E5E7EB;
      box-shadow:0 16px 40px rgba(15,23,42,.07);
      padding:14px 16px 16px;
    }

    .product-title{
      font-size:1.4rem;
      font-weight:800;
      color:#111827;
      margin-bottom:4px;
    }
    .product-meta{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      align-items:center;
      font-size:.8rem;
      color:#6B7280;
      margin-bottom:10px;
    }
    .product-store-pill{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:5px 10px;
      border-radius:999px;
      background:#EEF2FF;
      color:#4338CA;
      font-weight:500;
    }

    .product-price{
      font-size:1.6rem;
      font-weight:800;
      color:var(--brand-2);
      margin-bottom:4px;
    }
    .product-stock{
      font-size:.86rem;
      color:#16A34A;
      margin-bottom:10px;
    }
    .product-stock.out{
      color:var(--danger);
    }

    .product-desc-title{
      font-size:.9rem;
      font-weight:700;
      margin-top:8px;
      margin-bottom:4px;
    }
    .product-desc{
      font-size:.86rem;
      color:#4B5563;
      line-height:1.6;
      white-space:pre-line;
    }

    .product-form{
      margin-top:14px;
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      align-items:center;
    }
    .qty-box{
      display:flex;
      align-items:center;
      gap:6px;
      font-size:.85rem;
      color:#4B5563;
    }
    .qty-input{
      width:70px;
      border-radius:999px;
      border:1px solid #E5E7EB;
      padding:6px 10px;
      font-family:inherit;
      font-size:.86rem;
      text-align:center;
    }
    .btn-primary{
      border:none;
      border-radius:999px;
      background:var(--brand);
      color:#ffffff;
      font-size:.9rem;
      font-weight:600;
      padding:9px 18px;
      display:inline-flex;
      align-items:center;
      gap:8px;
      cursor:pointer;
      box-shadow:0 10px 26px rgba(107,67,186,.5);
      white-space:nowrap;
    }
    .btn-primary[disabled]{
      opacity:.6;
      cursor:not-allowed;
      box-shadow:none;
    }
    .btn-secondary{
      border-radius:999px;
      border:1px solid #D1D5DB;
      background:#ffffff;
      padding:8px 16px;
      font-size:.85rem;
      cursor:pointer;
      display:inline-flex;
      align-items:center;
      gap:6px;
      text-decoration:none;
      color:#374151;
    }

    .note-small{
      margin-top:8px;
      font-size:.75rem;
      color:#9CA3AF;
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

    @media (max-width:880px){
      .footer-grid{grid-template-columns:1fr 1fr;}
    }
    @media (max-width:640px){
      .nav-wrap{gap:12px;}
      .nav-links{display:none;}
      .footer-grid{grid-template-columns:1fr;}
      .copyright{flex-direction:column;gap:6px;}
    }
  </style>
</head>
<body>
@php
    /** @var \App\Models\Product $product */
    $store       = $product->store;
    $ratingAvg   = $product->rating_average ?? 0;
    $ratingCount = $product->rating_count ?? 0;

    // LOGIKA GAMBAR: sama seperti catalog -> pakai field image (storage) dulu,
    // lalu fallback ke accessor image_url kalau ada.
    $productImageUrl = null;
    if (!empty($product->image)) {
        $productImageUrl = asset('storage/'.$product->image);
    } elseif (!empty($product->image_url)) {
        $productImageUrl = $product->image_url;
    }
@endphp

{{-- NAVBAR --}}
<header class="nav">
  <div class="container nav-wrap">
    <a href="{{ route('catalog.user') }}" class="brand">
      <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify">
      <div>
        <div class="brand-title">Campify</div>
        <div class="brand-sub">Where Campus Meet Creativity</div>
      </div>
    </a>

    <div class="search">
      <form action="{{ route('shop.index') }}" method="GET">
        <i class="bi bi-search"></i>
        <input
          type="search"
          name="q"
          placeholder="Cari produk, kategori, atau toko"
          value="{{ request('q') }}"
        />
      </form>
    </div>

    <div class="nav-right">
      <nav class="nav-links">
        <a href="{{ route('catalog.user') }}" class="{{ request()->routeIs('catalog.user') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.index') ? 'active' : '' }}">Produk</a>
        <a href="{{ route('company') }}#tentang" class="{{ request()->routeIs('company') ? 'active' : '' }}">Tentang Kami</a>
      </nav>

      <div class="nav-icons">
        @php
          $cartCount = auth()->check()
              ? (auth()->user()->cartItems()->sum('qty') ?? 0)
              : 0;
        @endphp
        <a class="icon-btn" href="{{ route('cart.index') }}">
          <i class="bi bi-cart2"></i>
          @if($cartCount > 0)
            <span class="icon-badge">{{ $cartCount }}</span>
          @endif
        </a>

        @auth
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

<main>
  {{-- HERO / BREADCRUMB --}}
  <section class="product-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="{{ route('catalog.user') }}">Beranda</a>
        <span> / </span>
        <a href="{{ route('shop.index') }}">Produk</a>
        <span> / </span>
        <span class="current">{{ \Illuminate\Support\Str::limit($product->name, 40) }}</span>
      </div>
    </div>
  </section>

  {{-- PRODUCT DETAIL --}}
  <section class="product-main">
    <div class="container">
      <div class="product-shell">
        <div class="product-layout">
          {{-- LEFT: IMAGE --}}
          <div class="product-image-card">
            <div class="product-image-wrap">
              @if($productImageUrl)
                <img src="{{ $productImageUrl }}" alt="{{ $product->name }}">
              @else
                <div class="product-image-empty">
                  <i class="bi bi-image"></i>
                  <span>Belum ada foto produk</span>
                </div>
              @endif
            </div>
          </div>

          {{-- RIGHT: INFO --}}
          <div class="product-info-card">
            <h1 class="product-title">{{ $product->name }}</h1>

            <div class="product-meta">
              @if($store)
                <span class="product-store-pill">
                  <i class="bi bi-shop"></i>
                  {{ $store->name }}
                </span>
              @endif

              @if($ratingCount > 0)
                <span>
                  <i class="bi bi-star-fill" style="color:#FACC15;"></i>
                  {{ number_format($ratingAvg,1) }} ({{ $ratingCount }} ulasan)
                </span>
              @endif

              @if($product->category)
                <span>
                  <i class="bi bi-tag"></i>
                  {{ $product->category->name }}
                </span>
              @endif
            </div>

            <div class="product-price">
              Rp {{ number_format($product->price,0,',','.') }}
            </div>

            @if($product->stock > 0)
              <div class="product-stock">
                Stok tersedia: {{ $product->stock }} pcs
              </div>
            @else
              <div class="product-stock out">
                Stok habis / sementara tidak tersedia
              </div>
            @endif

            <div class="product-desc-title">Deskripsi Produk</div>
            <div class="product-desc">
              {{ $product->description ?: 'Belum ada deskripsi dari penjual.' }}
            </div>

            @auth
              <form action="{{ route('cart.add', $product) }}"
                    method="POST"
                    class="product-form">
                @csrf

                <div class="qty-box">
                  <span>Jumlah</span>
                  <input
                    type="number"
                    name="qty"
                    min="1"
                    max="{{ max(1, $product->stock) }}"
                    value="1"
                    class="qty-input"
                  >
                </div>

                <button type="submit"
                        class="btn-primary"
                        {{ $product->stock <= 0 ? 'disabled' : '' }}>
                  <i class="bi bi-cart-plus"></i>
                  <span>Tambah ke Keranjang</span>
                </button>

                <a href="{{ route('shop.index') }}" class="btn-secondary">
                  <i class="bi bi-arrow-left"></i>
                  <span>Kembali ke Produk</span>
                </a>
              </form>
            @else
              <div class="note-small" style="margin-top:12px;">
                Login dulu untuk menambahkan produk ke keranjang.
              </div>
              <a href="{{ route('login') }}" class="btn-primary" style="margin-top:10px;">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Login / Register</span>
              </a>
            @endauth

            <div class="note-small">
              Transaksi dan pengiriman diatur langsung oleh penjual kampus. Pastikan detail produk
              dan stok sesuai sebelum checkout.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

{{-- LOGOUT MODAL --}}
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
  <div class="container" style="margin-top:14px">
    <div class="copyright">
      <span>© {{ date('Y') }} Campify</span>
      <span>Made with ♥ by Campus Creators</span>
    </div>
  </div>
</footer>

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
