{{-- resources/views/cart/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Keranjang</title>

  {{-- CSRF untuk fetch PATCH --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- Font & Icons --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    :root{
      --brand:#6B43BA; --brand-2:#521276; --text:#0F172A; --muted:#6B7280;
      --line:#DDE7F4; --bg1:#EAF2FF; --bg2:#F7FBFF;
      --yellow:#FACC15; --green:#22C55E; --purple:#8B5CF6;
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

    /* NAVBAR (konsisten) */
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

    /* LOGOUT MODAL */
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

    /* HERO KERANJANG */
    .cart-hero{
      padding:22px 0 10px;
    }
    .cart-hero-inner{
      border-radius:26px;
      padding:18px 20px;
      background:
        radial-gradient(circle at 0% 0%,rgba(180,213,255,.6) 0%,transparent 55%),
        radial-gradient(circle at 100% 0%,rgba(226,232,255,.6) 0%,transparent 55%),
        linear-gradient(135deg,#ECFEFF 0%,#F9FAFF 40%,#FFFFFF 100%);
      border:1px solid rgba(209,213,219,.9);
      box-shadow:0 18px 40px rgba(148,163,184,.35);
      display:flex;
      justify-content:space-between;
      gap:16px;
      align-items:center;
      flex-wrap:wrap;
    }
    .cart-hero-main{
      max-width:560px;
    }
    .breadcrumb{
      font-size:.78rem;
      color:#9CA3AF;
      margin-bottom:6px;
    }
    .breadcrumb a{color:#9CA3AF;}
    .breadcrumb span.current{color:#6B7280;font-weight:500;}
    .cart-title{
      font-size:1.4rem;
      font-weight:800;
      color:#111827;
      margin-bottom:4px;
    }
    .cart-sub{
      font-size:.9rem;
      color:#4B5563;
      max-width:520px;
      margin-bottom:10px;
    }
    .cart-hero-pill{
      padding:7px 11px;
      border-radius:999px;
      font-size:.78rem;
      font-weight:600;
      background:#F3F4FF;
      color:#4338CA;
      border:1px solid #E5E7FB;
      display:inline-flex;
      align-items:center;
      gap:6px;
    }
    .cart-hero-pill i{font-size:.9rem;}
    .cart-hero-side{
      text-align:right;
      min-width:220px;
    }
    .cart-hero-side-stat{
      font-size:.86rem;
      color:#4B5563;
      margin-bottom:6px;
    }
    .cart-hero-side-stat b{
      font-size:1.1rem;
      color:#111827;
    }

    @media (max-width:880px){
      .cart-hero-inner{
        flex-direction:column;
        align-items:flex-start;
      }
      .cart-hero-side{text-align:left;}
    }

    /* MAIN CART LAYOUT */
    .cart-main{
      padding:18px 0 32px;
    }
    .cart-shell{
      border-radius:26px;
      background:linear-gradient(145deg,#F9FAFF 0%,#FFFFFF 45%,#EEF2FF 100%);
      box-shadow:0 20px 48px rgba(15,23,42,.08);
      padding:14px 16px 18px;
    }
    .cart-layout{
      display:grid;
      grid-template-columns: minmax(0,2fr) minmax(260px,1fr);
      gap:18px;
      align-items:flex-start;
    }
    @media (max-width:880px){
      .cart-layout{
        grid-template-columns:1fr;
      }
    }

    /* LEFT: ITEM LIST */
    .cart-list-card{
      background:#FFFFFF;
      border-radius:20px;
      border:1px solid #E5E7EB;
      box-shadow:0 16px 40px rgba(15,23,42,.07);
      padding:12px 14px 14px;
    }
    .cart-list-header{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:10px;
      margin-bottom:10px;
    }
    .cart-list-title{
      font-size:1rem;
      font-weight:800;
      color:#111827;
    }
    .cart-list-sub{
      font-size:.8rem;
      color:#6B7280;
    }
    .cart-list-actions{
      display:flex;
      align-items:center;
      gap:8px;
      font-size:.78rem;
    }
    .cart-small-link{
      color:#6B7280;
      text-decoration:underline;
      cursor:pointer;
    }

    .cart-items{
      display:flex;
      flex-direction:column;
      gap:10px;
    }
    .cart-item{
      display:grid;
      grid-template-columns:88px minmax(0,1.6fr) minmax(0,0.9fr);
      gap:12px;
      padding:9px 0;
      border-bottom:1px dashed #E5E7EB;
    }
    .cart-item:last-child{
      border-bottom:none;
    }
    @media (max-width:720px){
      .cart-item{
        grid-template-columns:88px minmax(0,1.6fr);
        grid-template-rows:auto auto;
      }
      .cart-item-right{
        grid-column:1 / -1;
      }
    }

    .cart-thumb-wrap{
      display:flex;
      gap:6px;
      align-items:flex-start;
    }
    .cart-check input{
      width:16px;
      height:16px;
      accent-color:var(--brand);
      cursor:pointer;
      margin-top:4px;
    }

    .cart-thumb{
      width:72px;
      height:72px;
      border-radius:14px;
      background:#F3F4F6;
      overflow:hidden;
      display:flex;
      align-items:center;
      justify-content:center;
    }
    .cart-thumb img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
    }
    .cart-thumb span{
      font-size:.78rem;
      color:#9CA3AF;
      text-align:center;
      padding:0 6px;
    }

    .cart-item-main{
      display:flex;
      flex-direction:column;
      gap:4px;
      min-width:0;
    }
    .cart-item-name{
      font-size:.9rem;
      font-weight:600;
      color:#111827;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }
    .cart-item-store{
      font-size:.78rem;
      color:#6B7280;
    }
    .cart-item-meta{
      font-size:.75rem;
      color:#9CA3AF;
    }

    .cart-item-right{
      display:flex;
      flex-direction:column;
      align-items:flex-end;
      justify-content:space-between;
      gap:6px;
    }
    .cart-price-row{
      display:flex;
      flex-direction:column;
      align-items:flex-end;
    }
    .cart-price{
      font-size:.9rem;
      font-weight:700;
      color:var(--brand-2);
    }
    .cart-subtotal{
      font-size:.78rem;
      color:#6B7280;
    }

    .cart-controls-row{
      display:flex;
      align-items:center;
      gap:8px;
    }
    .qty-control{
      display:inline-flex;
      align-items:center;
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
      padding:3px 6px;
      gap:4px;
    }
    .qty-btn{
      border:none;
      background:transparent;
      padding:2px 4px;
      cursor:pointer;
      font-size:.9rem;
      display:flex;
      align-items:center;
      justify-content:center;
      color:#4B5563;
    }
    .qty-input{
      width:32px;
      border:none;
      background:transparent;
      text-align:center;
      font-size:.8rem;
    }
    .cart-remove-btn{
      border:none;
      background:transparent;
      font-size:.78rem;
      color:#DC2626;
      display:inline-flex;
      align-items:center;
      gap:4px;
      cursor:pointer;
    }
    .cart-remove-btn i{font-size:.85rem;}

    /* RIGHT: SUMMARY */
    .cart-summary-card{
      background:#FFFFFF;
      border-radius:20px;
      border:1px solid #E5E7EB;
      box-shadow:0 16px 40px rgba(15,23,42,.07);
      padding:14px 15px 16px;
      position:sticky;
      top:86px;
    }
    .cart-summary-title{
      font-size:1rem;
      font-weight:800;
      color:#111827;
      margin-bottom:4px;
    }
    .cart-summary-sub{
      font-size:.8rem;
      color:#6B7280;
      margin-bottom:10px;
    }
    .cart-summary-row{
      display:flex;
      justify-content:space-between;
      align-items:center;
      font-size:.86rem;
      margin:4px 0;
      color:#4B5563;
    }
    .cart-summary-row.total{
      margin-top:8px;
      padding-top:6px;
      border-top:1px dashed #E5E7EB;
      font-weight:700;
      color:#111827;
    }
    .cart-summary-row.total span:last-child{
      font-size:1rem;
      color:var(--brand-2);
    }
    .cart-note{
      margin-top:8px;
      font-size:.75rem;
      color:#9CA3AF;
    }
    .cart-actions{
      margin-top:12px;
      display:flex;
      flex-direction:column;
      gap:8px;
    }
    .btn-primary{
      border:none;
      border-radius:999px;
      padding:9px 16px;
      font-size:.86rem;
      font-weight:600;
      background:var(--brand);
      color:#fff;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:6px;
      cursor:pointer;
      box-shadow:0 12px 28px rgba(107,67,186,.5);
      width:100%;
    }
    .btn-primary[disabled]{
      opacity:.6;
      cursor:not-allowed;
      box-shadow:none;
    }
    .btn-secondary{
      border-radius:999px;
      border:1px solid #E5E7EB;
      padding:8px 16px;
      font-size:.82rem;
      font-weight:600;
      background:#FFFFFF;
      color:#374151;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:6px;
      cursor:pointer;
      width:100%;
      text-decoration:none;
    }
    .btn-secondary i,
    .btn-primary i{font-size:.95rem;}

    /* EMPTY STATE */
    .cart-empty{
      padding:24px 12px 20px;
      text-align:center;
    }
    .cart-empty-icon{
      width:80px;
      height:80px;
      border-radius:24px;
      background:#EEF2FF;
      border:1px dashed #C7D2FE;
      margin:0 auto 10px;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:2rem;
      color:#4C1D95;
    }
    .cart-empty-title{
      font-weight:700;
      font-size:1rem;
      margin-bottom:4px;
    }
    .cart-empty-text{
      font-size:.86rem;
      color:#6B7280;
      margin-bottom:12px;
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
  /** @var \Illuminate\Support\Collection|\App\Models\CartItem[] $items */
  $items          = $items ?? collect();
  $cartLineCount  = $items->count();          // jumlah baris produk
  $cartQtyTotal   = $items->sum('qty');       // total pcs

  $subtotal = 0;
  foreach ($items as $it) {
      $unitPrice = $it->price ?? optional($it->product)->price ?? 0;
      $subtotal += $unitPrice * (int)$it->qty;
  }
  $shipping   = 0;
  $grandTotal = $subtotal + $shipping;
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
          <a class="icon-btn" href="{{ route('cart.index') }}">
            <i class="bi bi-cart2"></i>
            @if($cartQtyTotal > 0)
              <span class="icon-badge">{{ $cartQtyTotal }}</span>
            @endif
          </a>

          @auth
            <div class="profile-menu">
              <button type="button" class="icon-btn profile-toggle">
                <i class="bi bi-person-circle"></i>
              </button>

              <div class="profile-pop">
                {{-- Profile --}}
                <a href="{{ route('profile.edit') }}" class="profile-item">
                  <i class="bi bi-person"></i>
                  <span>Profile</span>
                </a>

                {{-- Pesanan saya --}}
                <a href="{{ route('orders.index.buyer') }}" class="profile-item">
                  <i class="bi bi-bag-check"></i>
                  <span>Pesanan saya</span>
                </a>

                {{-- Chat --}}
                <a href="{{ route('chat.index.buyer') }}" class="profile-item">
                  <i class="bi bi-chat-dots"></i>
                  <span>Chat</span>
                </a>

                {{-- Buka Toko --}}
                <a href="{{ route('store.create') }}" class="profile-item">
                  <i class="bi bi-shop"></i>
                  <span>Buka Toko</span>
                </a>

                {{-- Keluar --}}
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
    {{-- HERO KERANJANG --}}
    <section class="cart-hero">
      <div class="container">
        <div class="cart-hero-inner">
          <div class="cart-hero-main">
            <div class="breadcrumb">
              <a href="{{ route('catalog.user') }}">Beranda</a>
              <span> / </span>
              <a href="{{ route('shop.index') }}">Produk</a>
              <span> / </span>
              <span class="current">Keranjang</span>
            </div>
            <div class="cart-title">Keranjang Belanja Kamu</div>
            <div class="cart-sub">
              Review dulu isi keranjang sebelum lanjut ke pembayaran. Kamu bisa atur jumlah,
              hapus item, atau kembali ke katalog untuk tambah produk lain.
            </div>
            <div class="cart-hero-pill">
              <i class="bi bi-bag-heart"></i>
              <span>{{ $cartQtyTotal }} item di keranjang saat ini.</span>
            </div>
          </div>

          <div class="cart-hero-side">
            <div class="cart-hero-side-stat">
              Total estimasi<br>
              <b id="hero-total">Rp {{ number_format($grandTotal,0,',','.') }}</b>
            </div>
            <div class="cart-hero-side-stat" style="font-size:.8rem;color:#6B7280;">
              Belum termasuk ongkir & biaya tambahan (kalau ada).
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- MAIN CART --}}
    <section class="cart-main">
      <div class="container">
        <div class="cart-shell">
          <div class="cart-layout">

            {{-- LEFT: ITEM LIST --}}
            <div class="cart-list-card">
              <div class="cart-list-header">
                <div>
                  <div class="cart-list-title">Ringkasan keranjang</div>
                  <div class="cart-list-sub">
                    @if($cartLineCount > 0)
                      <span id="cart-selected-count">{{ $cartLineCount }}</span> produk siap diproses.
                    @else
                      Keranjangmu masih kosong.
                    @endif
                  </div>
                </div>
                @if($cartLineCount > 0)
                  <div class="cart-list-actions">
                    <a href="{{ route('shop.index') }}" class="cart-small-link">
                      <i class="bi bi-plus-circle"></i> Tambah produk lain
                    </a>
                  </div>
                @endif
              </div>

              @if($items->isEmpty())
                <div class="cart-empty">
                  <div class="cart-empty-icon">
                    <i class="bi bi-cart-x"></i>
                  </div>
                  <div class="cart-empty-title">Keranjang masih kosong</div>
                  <div class="cart-empty-text">
                    Mulai jelajahi produk di Campify dan tambahkan ke keranjangmu.
                  </div>
                  <a href="{{ route('shop.index') }}" class="btn-primary" style="width:auto;display:inline-flex;">
                    <i class="bi bi-search"></i>
                    <span>Jelajahi produk</span>
                  </a>
                </div>
              @else
                <div class="cart-items" id="cart-items">
                  @foreach($items as $item)
                    @php
                      $product   = $item->product;
                      $store     = optional($product)->store;
                      $unitPrice = $item->price ?? optional($product)->price ?? 0;
                      $lineTotal = $unitPrice * (int)$item->qty;
                      $maxStock  = max(1, optional($product)->stock ?? 0);
                    @endphp

                    <div class="cart-item js-cart-item"
                         data-id="{{ $item->id }}"
                         data-price="{{ (int) $unitPrice }}"
                         data-max="{{ $maxStock }}"
                         data-update-url="{{ route('cart.update', $item->id) }}">
                      <div class="cart-thumb-wrap">
                        <label class="cart-check">
                          <input type="checkbox" class="js-cart-select" checked>
                        </label>
                        <div class="cart-thumb">
                          @if($product)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name ?? 'Produk' }}">
                          @else
                            <span>Produk tidak tersedia</span>
                          @endif
                        </div>
                      </div>

                      <div class="cart-item-main">
                        <div class="cart-item-name" title="{{ $product->name ?? 'Produk dihapus' }}">
                          {{ \Illuminate\Support\Str::limit($product->name ?? 'Produk tidak tersedia', 42) }}
                        </div>
                        <div class="cart-item-store">
                          @if($store)
                            <i class="bi bi-shop"></i>
                            {{ $store->name }}
                          @else
                            <i class="bi bi-shop"></i>
                            Toko Mahasiswa
                          @endif
                        </div>
                        <div class="cart-item-meta">
                          @if($product && $product->stock > 0)
                            Stok tersedia • Minimal 1 pcs
                          @else
                            <span style="color:#DC2626;">Stok mungkin habis / produk dinonaktifkan</span>
                          @endif
                        </div>
                      </div>

                      <div class="cart-item-right">
                        <div class="cart-price-row">
                          <div class="cart-price">
                            Rp {{ number_format($unitPrice,0,',','.') }}
                          </div>
                          <div class="cart-subtotal">
                            Subtotal:
                            <span class="js-row-subtotal">
                              Rp {{ number_format($lineTotal,0,',','.') }}
                            </span>
                          </div>
                        </div>

                        <div class="cart-controls-row">
                          <div class="qty-control">
                            <button type="button" class="qty-btn js-qty-minus">
                              <i class="bi bi-dash"></i>
                            </button>
                            <input
                              type="number"
                              class="qty-input js-cart-qty"
                              value="{{ $item->qty }}"
                              min="1"
                              max="{{ $maxStock }}"
                              inputmode="numeric"
                            >
                            <button type="button" class="qty-btn js-qty-plus">
                              <i class="bi bi-plus"></i>
                            </button>
                          </div>

                          {{-- Form hapus item --}}
                          <form action="{{ route('cart.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item ini dari keranjang?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cart-remove-btn">
                              <i class="bi bi-trash3"></i>
                              <span>Hapus</span>
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>

            {{-- RIGHT: SUMMARY --}}
            <aside class="cart-summary-card">
              <div class="cart-summary-title">Ringkasan pembayaran</div>
              <div class="cart-summary-sub">
                Cek kembali total belanja sebelum lanjut ke proses checkout.
              </div>

              <div class="cart-summary-row">
                <span>Subtotal (<span id="summary-item-count">{{ $cartQtyTotal }}</span> item)</span>
                <span id="summary-subtotal">Rp {{ number_format($subtotal,0,',','.') }}</span>
              </div>
              <div class="cart-summary-row">
                <span>Perkiraan ongkir</span>
                <span>Rp {{ number_format($shipping,0,',','.') }}</span>
              </div>

              <div class="cart-summary-row total">
                <span>Total</span>
                <span id="summary-total">Rp {{ number_format($grandTotal,0,',','.') }}</span>
              </div>

              <div class="cart-note">
                Ongkir & detail pembayaran final akan muncul di halaman checkout. Pastikan alamat
                pengirimanmu sudah benar di profil / saat checkout.
              </div>

              <div class="cart-actions">
                <form id="checkout-form" action="{{ route('checkout.create') }}" method="GET">
                  <div id="checkout-items-container"></div>
                  <button type="submit" class="btn-primary" {{ $cartLineCount === 0 ? 'disabled' : '' }}>
                    <i class="bi bi-credit-card"></i>
                    <span>Lanjut ke checkout</span>
                  </button>
                </form>

                <a href="{{ route('shop.index') }}" class="btn-secondary">
                  <i class="bi bi-arrow-left"></i>
                  <span>Kembali belanja</span>
                </a>
              </div>
            </aside>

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
      /* DROPDOWN PROFILE */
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

      /* MODAL LOGOUT */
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

      /* ==== CART LOGIC: checkbox + auto-update qty ==== */
      const tokenMeta = document.querySelector('meta[name="csrf-token"]');
      const csrf = tokenMeta ? tokenMeta.getAttribute('content') : '';

      const rows = document.querySelectorAll('.js-cart-item');
      const selectedCountEl = document.getElementById('cart-selected-count');
      const summaryItemCountEl = document.getElementById('summary-item-count');
      const summarySubtotalEl = document.getElementById('summary-subtotal');
      const summaryTotalEl = document.getElementById('summary-total');
      const heroTotalEl = document.getElementById('hero-total');

      function toInt(v){
        const n = parseInt(v, 10);
        return isNaN(n) ? 0 : n;
      }
      function formatRupiah(num){
        return 'Rp ' + num.toLocaleString('id-ID');
      }

      function recalcTotals(){
        let total = 0;
        let selectedLines = 0;
        let selectedQty = 0;

        rows.forEach(row => {
          const price = toInt(row.dataset.price || '0');
          const qtyInput = row.querySelector('.js-cart-qty');
          const select = row.querySelector('.js-cart-select');
          const rowSubEl = row.querySelector('.js-row-subtotal');

          if (!qtyInput) return;
          let qty = toInt(qtyInput.value || '1');
          const sub = price * qty;

          if (rowSubEl) {
            rowSubEl.textContent = formatRupiah(sub);
          }

          if (select && select.checked) {
            selectedLines += 1;
            selectedQty += qty;
            total += sub;
          }
        });

        if (selectedCountEl) selectedCountEl.textContent = selectedLines;
        if (summaryItemCountEl) summaryItemCountEl.textContent = selectedQty;
        if (summarySubtotalEl) summarySubtotalEl.textContent = formatRupiah(total);
        if (summaryTotalEl) summaryTotalEl.textContent = formatRupiah(total);
        if (heroTotalEl) heroTotalEl.textContent = formatRupiah(total);
      }

      function saveQty(row, qty){
        const url = row.dataset.updateUrl;
        if (!url || !csrf) return;

        const params = new URLSearchParams();
        params.append('_method', 'PATCH');
        params.append('_token', csrf);
        params.append('qty', qty);

        fetch(url, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: params
        }).catch(() => {
          console.error('Gagal update qty cart.');
        });
      }

      rows.forEach(row => {
        const maxStock = toInt(row.dataset.max || '0') || 9999;
        const qtyInput = row.querySelector('.js-cart-qty');
        const minusBtn = row.querySelector('.js-qty-minus');
        const plusBtn  = row.querySelector('.js-qty-plus');
        const select   = row.querySelector('.js-cart-select');

        function clampAndSave(){
          if (!qtyInput) return;
          let qty = toInt(qtyInput.value || '1');
          if (qty < 1) qty = 1;
          if (maxStock && qty > maxStock) qty = maxStock;
          qtyInput.value = qty;
          saveQty(row, qty);
          recalcTotals();
        }

        if (minusBtn) {
          minusBtn.addEventListener('click', function () {
            let qty = toInt(qtyInput.value || '1');
            if (qty > 1) {
              qtyInput.value = qty - 1;
              clampAndSave();
            }
          });
        }
        if (plusBtn) {
          plusBtn.addEventListener('click', function () {
            let qty = toInt(qtyInput.value || '1') + 1;
            qtyInput.value = qty;
            clampAndSave();
          });
        }
        if (qtyInput) {
          qtyInput.addEventListener('change', clampAndSave);
        }
        if (select) {
          select.addEventListener('change', recalcTotals);
        }
      });

      recalcTotals();

      // Checkout: hanya item yang dicentang
      const checkoutForm = document.getElementById('checkout-form');
      const checkoutContainer = document.getElementById('checkout-items-container');

      if (checkoutForm && checkoutContainer) {
        checkoutForm.addEventListener('submit', function (e) {
          checkoutContainer.innerHTML = '';
          let selected = 0;

          rows.forEach(row => {
            const select = row.querySelector('.js-cart-select');
            if (select && select.checked) {
              selected++;
              const input = document.createElement('input');
              input.type = 'hidden';
              input.name = 'items[]';
              input.value = row.dataset.id;
              checkoutContainer.appendChild(input);
            }
          });

          if (!selected) {
            e.preventDefault();
            alert('Pilih minimal 1 produk dulu.');
          }
        });
      }
    });
  </script>
</body>
</html>
