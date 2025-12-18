{{-- resources/views/shop/show.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Detail Produk</title>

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

    /* ========== NAVBAR ========== */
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
      transition:color .2s ease, box-shadow .2s ease, transform .2s ease;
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
    .nav-links a.active{color:var(--brand);}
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
    .profile-item i{font-size:1rem;color:#4B5563;}
    .profile-item:hover{
      background:rgba(129,140,248,.14);
      color:#111827;
    }
    .profile-item-danger{color:#DC2626;}
    .profile-item-danger i{color:#DC2626;}
    .profile-item-danger:hover{background:rgba(248,113,113,.12);}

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

    /* ========== BREADCRUMB & WRAPPER ========== */
    .page-wrap{padding:22px 0 30px;}
    .breadcrumb{
      font-size:.8rem;
      color:#9CA3AF;
      margin-bottom:10px;
    }
    .breadcrumb a{color:#9CA3AF;}
    .breadcrumb span.current{color:#6B7280;font-weight:500;}

    .back-row{
      display:flex;
      justify-content:flex-start;
      margin-bottom:6px;
    }
    .back-btn{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:6px 12px;
      border-radius:999px;
      background:#FFFFFF;
      border:1px solid #E5E7EB;
      font-size:.8rem;
      font-weight:500;
      color:#4B5563;
      box-shadow:0 8px 20px rgba(15,23,42,.06);
      text-decoration:none;
    }
    .back-btn i{font-size:.9rem;}
    .back-btn:hover{
      background:#F9FAFB;
      color:#111827;
    }

    /* ========== PRODUCT MAIN GRID ========== */
    .product-shell{
      border-radius:26px;
      background:linear-gradient(145deg,#F9FAFF 0%,#FFFFFF 40%,#EEF2FF 100%);
      box-shadow:0 20px 50px rgba(15,23,42,.12);
      padding:18px 20px 20px;
    }
    .product-grid{
      display:grid;
      grid-template-columns:1.05fr .95fr;
      gap:22px;
      align-items:flex-start;
    }
    @media (max-width:880px){
      .product-grid{grid-template-columns:1fr;}
    }

    /* LEFT: GALLERY */
    .pd-gallery-main{
      border-radius:22px;
      background:#F3F4F6;
      padding:10px;
      box-shadow:0 14px 32px rgba(15,23,42,.12);
    }
    .pd-gallery-main-inner{
      border-radius:18px;
      background:#ffffff;
      height:320px;
      display:flex;
      align-items:center;
      justify-content:center;
      overflow:hidden;
    }
    .pd-gallery-main-inner img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
    }
    .pd-no-photo{font-size:.9rem;color:#9CA3AF;}
    .pd-gallery-thumbs{
      margin-top:10px;
      display:flex;
      gap:10px;
      align-items:center;
    }
    .pd-thumb{
      width:70px;
      height:70px;
      border-radius:16px;
      overflow:hidden;
      background:#E5E7EB;
      display:flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
      border:2px solid transparent;
      transition:border-color .15s ease, transform .15s ease, box-shadow .15s ease;
    }
    .pd-thumb img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
    }
    .pd-thumb.is-active{
      border-color:var(--brand);
      box-shadow:0 8px 18px rgba(107,67,186,.3);
      transform:translateY(-1px);
    }

    /* RIGHT: INFO */
    .pd-title{
      font-size:1.4rem;
      font-weight:800;
      color:#111827;
      margin:0 0 6px;
    }
    .pd-store{
      font-size:.9rem;
      color:#6B7280;
      margin-bottom:8px;
    }
    .pd-store a{
      color:var(--brand-2);
      font-weight:600;
    }

    .pd-meta-top{
      display:flex;
      flex-wrap:wrap;
      gap:8px;
      margin-bottom:12px;
    }
    .pd-chip{
      padding:5px 11px;
      border-radius:999px;
      font-size:.78rem;
      font-weight:600;
      display:inline-flex;
      align-items:center;
      gap:6px;
      background:#EEF2FF;
      color:#312E81;
    }
    .pd-chip.in-stock{
      background:rgba(34,197,94,.12);
      color:#166534;
    }
    .pd-chip i{font-size:.9rem;}

    .pd-rating-row{
      display:flex;
      align-items:center;
      gap:10px;
      font-size:.85rem;
      color:#6B7280;
      margin-bottom:12px;
    }
    .pd-stars{
      color:#FACC15;
      display:flex;
      gap:2px;
    }

    .pd-price-row{
      display:flex;
      align-items:flex-end;
      gap:10px;
      margin-bottom:8px;
    }
    .pd-price-main{
      font-size:1.5rem;
      font-weight:800;
      color:var(--brand-2);
    }
    .pd-price-strike{
      font-size:.96rem;
      color:#9CA3AF;
      text-decoration:line-through;
    }
    .pd-price-note{
      font-size:.78rem;
      color:#6B7280;
      margin-bottom:10px;
    }

    .pd-meta-list{
      margin:10px 0 14px;
      font-size:.84rem;
      color:#4B5563;
    }
    .pd-meta-list div{
      margin-bottom:4px;
      display:flex;
      gap:6px;
    }
    .pd-meta-label{
      min-width:70px;
      color:#6B7280;
    }

    .pd-actions{
      display:flex;
      flex-wrap:wrap;
      align-items:center;
      gap:10px;
      margin-top:10px;
    }
    .qty-box{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:6px 10px;
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
      font-size:.82rem;
    }
    .qty-box input{
      width:48px;
      border:none;
      background:transparent;
      text-align:center;
      font:inherit;
      outline:none;
    }
    .btn-add-cart{
      border:none;
      border-radius:999px;
      padding:9px 18px;
      font-size:.9rem;
      font-weight:700;
      cursor:pointer;
      background:var(--brand);
      color:#fff;
      box-shadow:0 14px 32px rgba(107,67,186,.55);
      display:inline-flex;
      align-items:center;
      gap:8px;
    }
    .btn-buy-now{
      border:none;
      border-radius:999px;
      padding:9px 16px;
      font-size:.9rem;
      font-weight:700;
      cursor:pointer;
      background:#111827;
      color:#fff;
      display:inline-flex;
      align-items:center;
      gap:6px;
    }

    .pd-share{
      margin-top:14px;
      font-size:.8rem;
      color:#6B7280;
      display:flex;
      align-items:center;
      gap:6px;
    }
    .pd-share a{
      width:28px;
      height:28px;
      border-radius:999px;
      display:grid;
      place-items:center;
      background:#F3F4FF;
      color:#4C1D95;
      font-size:.9rem;
    }

    /* ========== TABS ========== */
    .tabs-wrap{
      margin-top:22px;
      border-radius:20px;
      background:#FFFFFF;
      box-shadow:0 14px 32px rgba(15,23,42,.08);
      padding:16px 18px 18px;
    }
    .tabs-header{
      display:flex;
      gap:14px;
      border-bottom:1px solid #E5E7EB;
      margin-bottom:12px;
    }
    .tab-btn{
      border:none;
      background:transparent;
      padding:8px 10px;
      font-size:.86rem;
      font-weight:600;
      color:#6B7280;
      cursor:pointer;
      position:relative;
    }
    .tab-btn.is-active{color:var(--brand-2);}
    .tab-btn.is-active::after{
      content:"";
      position:absolute;
      left:10px;
      right:10px;
      bottom:-1px;
      height:2px;
      border-radius:999px;
      background:linear-gradient(90deg,#A855F7,#6366F1);
    }
    .tab-panel{display:none;font-size:.86rem;color:#4B5563;line-height:1.7;}
    .tab-panel.is-active{display:block;}

    .desc-list{
      margin-top:6px;
      padding-left:18px;
    }
    .desc-list li{margin:2px 0;}

    /* REVIEW MOCKUP */
    .review-summary{
      display:flex;
      flex-wrap:wrap;
      gap:18px;
      margin-bottom:16px;
    }
    .review-score{
      padding:10px 14px;
      border-radius:16px;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
      min-width:150px;
    }
    .review-score-main{
      font-size:1.4rem;
      font-weight:800;
    }
    .review-score-sub{
      font-size:.78rem;
      color:#6B7280;
    }
    .review-bars{
      flex:1;
      min-width:220px;
      font-size:.78rem;
      color:#6B7280;
    }
    .review-bar-row{
      display:flex;
      align-items:center;
      gap:6px;
      margin:3px 0;
    }
    .review-bar-track{
      flex:1;
      height:6px;
      border-radius:999px;
      background:#E5E7EB;
      overflow:hidden;
    }
    .review-bar-fill{
      height:100%;
      width:70%;
      border-radius:999px;
      background:linear-gradient(90deg,#FACC15,#A855F7);
    }

    .review-list{
      margin-top:8px;
      display:flex;
      flex-direction:column;
      gap:14px;
    }
    .review-item{
      padding:10px 0;
      border-top:1px dashed #E5E7EB;
    }
    .review-head{
      display:flex;
      justify-content:space-between;
      gap:8px;
      font-size:.82rem;
      margin-bottom:4px;
    }
    .review-name{font-weight:600;}
    .review-date{color:#9CA3AF;}
    .review-text{font-size:.84rem;color:#4B5563;}

    /* ========== RELATED PRODUCTS ========== */
    .related-section{margin-top:26px;}
    .related-header{
      display:flex;
      justify-content:space-between;
      align-items:flex-end;
      margin-bottom:12px;
    }
    .related-title{
      font-size:1.1rem;
      font-weight:800;
      color:#111827;
    }
    .related-sub{
      font-size:.84rem;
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
      grid-template-columns:repeat(4,minmax(0,1fr));
      gap:14px;
    }
    @media (max-width:1024px){
      .products-grid{grid-template-columns:repeat(3,minmax(0,1fr));}
    }
    @media (max-width:768px){
      .products-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
    }

    .product-card{
      border-radius:18px;
      background:#fff;
      border:1px solid #E5E7EB;
      overflow:hidden;
      box-shadow:0 10px 24px rgba(15,23,42,.05);
      display:flex;
      flex-direction:column;
      text-decoration:none;
      color:inherit;
      transition:transform .16s ease, box-shadow .16s ease, border-color .16s ease;
    }
    .product-card:hover{
      transform:translateY(-2px);
      box-shadow:0 16px 36px rgba(15,23,42,.12);
      border-color:var(--brand);
    }
    .product-thumb{
      width:100%;
      height:130px;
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
    .product-body{padding:9px 10px 11px;}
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
      font-size:.86rem;
      font-weight:700;
      color:var(--brand-2);
    }

    /* FOOTER */
    footer{margin:32px 0 16px;}
    .footer-grid{
      display:grid;
      grid-template-columns:2fr 1.6fr 1.6fr 1.2fr;
      gap:18px;
    }
    .f-title{font-weight:700;margin-bottom:6px;}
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
    .f-list a{text-decoration:none;color:inherit;}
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

    @media (max-width:640px){
      .nav-wrap{gap:12px;}
      .nav-links{display:none;}
      .copyright{flex-direction:column;gap:6px;}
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
          <a href="{{ route('catalog.user') }}">Beranda</a>
          <a href="{{ route('shop.index') }}" class="active">Produk</a>
          <a href="{{ route('company') }}#tentang">Tentang Kami</a>
        </nav>

        <div class="nav-icons">
          @auth
            <a class="icon-btn" href="{{ route('notifications.index') }}">
              <i class="bi bi-bell"></i>
            </a>
          @endauth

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

  @php
      $imagePath   = $product->thumbnail_path ?? $product->image;
      $ratingValue = $product->rating ?? 0;
      $ratingCount = $product->reviews_count ?? 0;

      // fallback: kalau previous kosong, balik ke shop.index
      $backUrl = url()->previous() ?: route('shop.index');
  @endphp

  <main class="page-wrap">
    <div class="container">

      <div class="back-row">
        <a href="{{ $backUrl }}" class="back-btn">
          <i class="bi bi-arrow-left"></i>
          <span>Kembali</span>
        </a>
      </div>

      {{-- BREADCRUMB --}}
      <div class="breadcrumb">
        <a href="{{ route('catalog.user') }}">Beranda</a>
        <span> / </span>
        <a href="{{ route('shop.index') }}">Produk</a>
        <span> / </span>
        <span class="current">{{ $product->name }}</span>
      </div>

      <div class="product-shell">
        <div class="product-grid">
          {{-- LEFT: GALLERY --}}
          <div>
            <div class="pd-gallery-main">
              <div class="pd-gallery-main-inner" id="pd-main-image">
                @if($imagePath)
                  <img src="{{ asset('storage/'.$imagePath) }}" alt="{{ $product->name }}">
                @else
                  <span class="pd-no-photo">Belum ada foto produk</span>
                @endif
              </div>
            </div>

            @if($imagePath)
              <div class="pd-gallery-thumbs" id="pd-thumbs">
                <div class="pd-thumb is-active">
                  <img src="{{ asset('storage/'.$imagePath) }}" alt="Foto utama">
                </div>
                <div class="pd-thumb">
                  <img src="{{ asset('storage/'.$imagePath) }}" alt="Foto lain">
                </div>
                <div class="pd-thumb">
                  <img src="{{ asset('storage/'.$imagePath) }}" alt="Foto lain">
                </div>
              </div>
            @endif
          </div>

          {{-- RIGHT: INFO --}}
          <div>
            <h1 class="pd-title">{{ $product->name }}</h1>

            <div class="pd-store">
              Dari
              <strong>{{ optional($product->store)->name ?? 'Toko Mahasiswa' }}</strong>
            </div>

            <div class="pd-meta-top">
              <div class="pd-chip in-stock">
                <i class="bi bi-check-circle"></i>
                <span>
                  @if($product->stock > 0)
                    Stok tersedia ({{ $product->stock }})
                  @else
                    Stok habis
                  @endif
                </span>
              </div>

              @if($product->category)
                <div class="pd-chip">
                  <i class="bi bi-grid-3x3-gap"></i>
                  <span>{{ $product->category->name }}</span>
                </div>
              @endif
            </div>

            <div class="pd-rating-row">
              <div class="pd-stars">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-half"></i>
              </div>
              <span>
                @if($ratingValue > 0)
                  {{ number_format($ratingValue,1) }} · {{ $ratingCount }} ulasan
                @else
                  Belum ada rating
                @endif
              </span>
            </div>

            <div class="pd-price-row">
              <div class="pd-price-main">
                Rp {{ number_format($product->price,0,',','.') }}
              </div>
              {{-- <div class="pd-price-strike">Rp 60.000</div> --}}
            </div>
            <div class="pd-price-note">
              Harga sudah disesuaikan untuk lingkungan kampus. Support bisnis temanmu sendiri.
            </div>

            <div class="pd-meta-list">
              <div>
                <span class="pd-meta-label">SKU</span>
                <span>{{ $product->id }}</span>
              </div>
              <div>
                <span class="pd-meta-label">Kategori</span>
                <span>{{ $product->category->name ?? '-' }}</span>
              </div>
              <div>
                <span class="pd-meta-label">Toko</span>
                <span>{{ optional($product->store)->name ?? '-' }}</span>
              </div>
            </div>

            <form action="{{ route('cart.add', $product) }}" method="POST" class="pd-actions">
  @csrf

  <div class="qty-box">
    <span>Qty</span>
    <input
      type="number"
      name="qty"
      min="1"
      value="1"
    >
  </div>

  {{-- Tambah ke keranjang biasa --}}
  <button type="submit" class="btn-add-cart" name="buy_now" value="0">
    <i class="bi bi-cart-plus"></i>
    <span>Tambah ke Keranjang</span>
  </button>

  {{-- Beli sekarang: langsung redirect ke checkout dengan item ini saja --}}
  <button type="submit" class="btn-buy-now" name="buy_now" value="1">
    <i class="bi bi-bag-check"></i>
    <span>Beli Sekarang</span>
  </button>
</form>


            <div class="pd-share">
              <span>Bagikan:</span>
              <a href="#"><i class="bi bi-whatsapp"></i></a>
              <a href="#"><i class="bi bi-instagram"></i></a>
              <a href="#"><i class="bi bi-link-45deg"></i></a>
            </div>
          </div>
        </div>

        {{-- TABS --}}
        <div class="tabs-wrap">
          <div class="tabs-header">
            <button type="button" class="tab-btn is-active" data-tab="desc">Deskripsi</button>
            <button type="button" class="tab-btn" data-tab="info">Info Tambahan</button>
            <button type="button" class="tab-btn" data-tab="review">Review</button>
          </div>

          <div class="tab-panel is-active" id="tab-desc">
            @if($product->description)
              <p>{{ $product->description }}</p>
            @else
              <p>
                Belum ada deskripsi detail dari penjual. Kalau kamu tertarik,
                pakai fitur chat untuk tanya langsung ke seller.
              </p>
            @endif
          </div>

          <div class="tab-panel" id="tab-info">
            <p>
              Informasi tambahan bisa berisi spesifikasi produk (bahan, ukuran, varian, cara pakai, dsb).
              Untuk sekarang:
            </p>
            <ul class="desc-list">
              <li>Stok saat ini: {{ $product->stock }}</li>
              <li>Kategori: {{ $product->category->name ?? '-' }}</li>
              <li>Seller: {{ optional($product->store)->name ?? '-' }}</li>
            </ul>
          </div>

          <div class="tab-panel" id="tab-review">
            <div class="review-summary">
              <div class="review-score">
                <div class="review-score-main">
                  @if($ratingValue > 0)
                    {{ number_format($ratingValue,1) }}
                  @else
                    –
                  @endif
                </div>
                <div class="pd-stars" style="margin:4px 0 6px;">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-half"></i>
                </div>
                <div class="review-score-sub">
                  @if($ratingCount > 0)
                    Berdasarkan {{ $ratingCount }} ulasan
                  @else
                    Belum ada ulasan pembeli
                  @endif
                </div>
              </div>

              <div class="review-bars">
                <div class="review-bar-row">
                  <span>5 Star</span>
                  <div class="review-bar-track"><div class="review-bar-fill" style="width:80%"></div></div>
                </div>
                <div class="review-bar-row">
                  <span>4 Star</span>
                  <div class="review-bar-track"><div class="review-bar-fill" style="width:40%"></div></div>
                </div>
                <div class="review-bar-row">
                  <span>3 Star</span>
                  <div class="review-bar-track"><div class="review-bar-fill" style="width:20%"></div></div>
                </div>
                <div class="review-bar-row">
                  <span>2 Star</span>
                  <div class="review-bar-track"><div class="review-bar-fill" style="width:10%"></div></div>
                </div>
                <div class="review-bar-row">
                  <span>1 Star</span>
                  <div class="review-bar-track"><div class="review-bar-fill" style="width:5%"></div></div>
                </div>
              </div>
            </div>

            {{-- Placeholder list – nanti diganti data asli kalau fitur ulasan sudah jadi --}}
            <div class="review-list">
              <div class="review-item">
                <div class="review-head">
                  <span class="review-name">Mahasiswa Pradita</span>
                  <span class="review-date">Contoh ulasan</span>
                </div>
                <div class="pd-stars" style="font-size:.8rem;margin-bottom:2px;">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star"></i>
                </div>
                <div class="review-text">
                  Contoh isi review. Nanti blok ini tinggal diganti loop dari tabel ulasan.
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- RELATED PRODUCTS --}}
        @if($related->isNotEmpty())
          <section class="related-section">
            <div class="related-header">
              <div>
                <div class="related-title">Produk Terkait dari Toko Ini</div>
                <div class="related-sub">
                  Lihat juga produk lain dari {{ optional($product->store)->name ?? 'toko ini' }}.
                </div>
              </div>
              <a href="{{ route('shop.index', ['q' => optional($product->store)->name]) }}" class="section-link">
                Jelajahi semua produk toko →
              </a>
            </div>

            <div class="products-grid">
              @foreach($related as $item)
                @php $relImage = $item->thumbnail_path ?? $item->image; @endphp
                <a href="{{ route('shop.show', $item->id) }}" class="product-card">
                  <div class="product-thumb">
                    @if($relImage)
                      <img src="{{ asset('storage/'.$relImage) }}" alt="{{ $item->name }}">
                    @else
                      <span style="font-size:.8rem;color:#9CA3AF;">Belum ada foto</span>
                    @endif
                  </div>
                  <div class="product-body">
                    <div class="product-name" title="{{ $item->name }}">
                      {{ \Illuminate\Support\Str::limit($item->name, 40) }}
                    </div>
                    <div class="product-store">
                      {{ optional($item->store)->name ?? 'Toko Mahasiswa' }}
                    </div>
                    <div class="product-price">
                      Rp {{ number_format($item->price,0,',','.') }}
                    </div>
                  </div>
                </a>
              @endforeach
            </div>
          </section>
        @endif
      </div>
    </div>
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

      /* LOGOUT MODAL */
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

      /* TABS */
      const tabButtons = document.querySelectorAll('.tab-btn');
      const panels = {
        desc: document.getElementById('tab-desc'),
        info: document.getElementById('tab-info'),
        review: document.getElementById('tab-review'),
      };

      tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
          const target = btn.dataset.tab;
          tabButtons.forEach(b => b.classList.remove('is-active'));
          btn.classList.add('is-active');

          Object.keys(panels).forEach(key => {
            panels[key].classList.toggle('is-active', key === target);
          });
        });
      });

      /* GALLERY THUMBS */
      const main   = document.getElementById('pd-main-image');
      const thumbs = document.querySelectorAll('#pd-thumbs .pd-thumb');
      thumbs.forEach(th => {
        th.addEventListener('click', () => {
          thumbs.forEach(t => t.classList.remove('is-active'));
          th.classList.add('is-active');
          const img = th.querySelector('img');
          if (img && main) {
            const mainImg = main.querySelector('img');
            if (mainImg) mainImg.src = img.src;
          }
        });
      });
    });
  </script>
</body>
</html>
