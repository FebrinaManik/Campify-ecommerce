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

    /* ========== NAVBAR ========== */
    .nav{
      position:sticky;
      top:0;
      z-index:20;
      background:#fff;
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
      transition:
        color .2s ease,
        box-shadow .2s ease,
        transform .2s ease;
    }
    .nav-links a::before{
      content:"";
      position:absolute;
      inset:0;
      border-radius:inherit;
      background:
        radial-gradient(150% 150% at 0 0, rgba(189,140,255,.24), transparent 60%);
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
    .btn-login i{font-size:1rem;}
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
      transition:transform .12s ease, box-shadow .12s ease, filter .12s ease;
    }
    .btn-logout-confirm:hover{
      transform:translateY(-1px);
      box-shadow:0 16px 32px rgba(220,38,38,.65);
      filter:brightness(1.02);
    }

    /* ========== HERO BANNER (SLIDER FOTO, TEKS PER SLIDE) ========== */
    .hero-wrap{
      padding:24px 0 10px;
    }
    .hero-shell{
      position:relative;
      border-radius:28px;
      overflow:hidden;
      height:340px;
      background:#020617;
      box-shadow:0 24px 60px rgba(15,23,42,.3);
    }
    .hero-slides{
      position:absolute;
      inset:0;
    }
    .hero-slide{
      position:absolute;
      inset:0;
      background-position:center;
      background-size:cover;
      background-repeat:no-repeat;
      opacity:0;
      transition:opacity .7s ease;
    }
    .hero-slide.is-active{
      opacity:1;
    }
    .hero-overlay{
      position:absolute;
      inset:0;
      background:linear-gradient(180deg,rgba(0,0,0,.15),rgba(0,0,0,.78));
    }
    .hero-inner{
      position:absolute;
      inset:0;
      display:flex;
      align-items:center;
      justify-content:flex-start;
    }
    .hero-inner-content{
      width:100%;
      max-width:520px;
      margin:0;
      padding:0 24px;
      color:#fff;
      text-align:left;
    }
    .hero-chip{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:6px 14px;
      border-radius:999px;
      background:rgba(15,23,42,.8);
      border:1px solid rgba(148,163,184,.7);
      font-size:.78rem;
      font-weight:600;
      margin-bottom:14px;
      box-shadow:0 12px 30px rgba(15,23,42,.85);
      backdrop-filter:blur(10px);
    }
    .hero-chip-dot{
      width:8px;
      height:8px;
      border-radius:999px;
      background:radial-gradient(circle at 30% 30%,#22C55E,#14532D);
      box-shadow:0 0 0 4px rgba(34,197,94,.35);
    }
    .hero-lines{
      font-weight:800;
      font-size:1.6rem;
      line-height:1.3;
      text-shadow:0 8px 20px rgba(0,0,0,.7);
      max-width:520px;
    }
    .hero-sub{
      margin-top:8px;
      font-size:.9rem;
      opacity:.96;
      max-width:520px;
      line-height:1.7;
    }
    .hero-dots{
      position:absolute;
      bottom:14px;
      left:0;
      right:0;
      display:flex;
      justify-content:center;
      gap:8px;
      z-index:2;
    }
    .hero-dot{
      width:8px;
      height:8px;
      border-radius:999px;
      background:rgba(255,255,255,.55);
      cursor:pointer;
      transition:width .16s ease, background .16s ease, transform .16s ease;
    }
    .hero-dot.is-active{
      width:18px;
      background:#FACC15;
      transform:translateY(-1px);
    }

    /* ========== CATEGORY STRIP (VERSI FOTO, 3 KOLOM) ========== */
    .category-section{
      margin-top:18px;
    }
    .category-shell{
      border-radius:22px;
      background:linear-gradient(90deg,#FEF3C7,#ECFEFF);
      padding:14px 18px 16px;
      box-shadow:0 12px 30px rgba(15,23,42,.08);
    }
    .category-shell a{
      text-decoration:none;
    }
    .category-row{
      display:grid;
      grid-template-columns:repeat(3,minmax(0,1fr));
      gap:12px;
    }
    @media (max-width:720px){
      .category-row{
        grid-template-columns:1fr;
      }
    }
    .cat-card{
      border-radius:22px;
      padding:12px 18px;
      display:flex;
      align-items:center;
      gap:14px;
      border:2px solid transparent;
      font-size:.95rem;
      font-weight:700;
      color:#F9FAFB;
      text-decoration:none;
      cursor:pointer;
      transition:
        transform .16s ease,
        box-shadow .16s ease,
        border-color .16s ease,
        filter .16s ease;
    }
    .cat-card.cat-fashion{background:#FBBF24;}
    .cat-card.cat-food{background:#22C55E;}
    .cat-card.cat-service{background:#8B5CF6;}

    .cat-icon{
      width:58px;
      height:58px;
      border-radius:18px;
      overflow:hidden;
      display:flex;
      align-items:center;
      justify-content:center;
      background:rgba(255,255,255,.12);
      flex-shrink:0;
    }
    .cat-icon img{
      width:100%;
      height:100%;
      object-fit:contain;
      display:block;
    }

    .cat-label{
      display:flex;
      flex-direction:column;
      color:#F9FAFB;
    }
    .cat-label .title{
      font-weight:700;
      font-size:.96rem;
    }
    .cat-label .sub{
      font-size:.78rem;
      font-weight:500;
      opacity:.95;
    }

    .cat-card.active,
    .cat-card:hover{
      transform:translateY(-2px);
      box-shadow:0 14px 32px rgba(15,23,42,.22);
      border-color:rgba(255,255,255,.96);
      filter:brightness(1.03);
    }

    /* ========== SECTION PRODUK ========== */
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
      font-size:.86rem;
      color:var(--muted);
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
    @media (max-width:1100px){
      .products-grid{grid-template-columns:repeat(4,minmax(0,1fr));}
    }
    @media (max-width:860px){
      .products-grid{grid-template-columns:repeat(3,minmax(0,1fr));}
    }
    @media (max-width:640px){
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

    .product-body{
      padding:9px 10px 11px;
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
      font-size:.86rem;
      font-weight:700;
      color:var(--brand-2);
    }

    /* ========== SECTION UNGU: Show Creativity ========== */
    .purple-section{
      background:radial-gradient(circle at top left,#C4B5FD 0%,#4C1D95 40%,#1E1B4B 100%);
      color:#fff;
      margin-top:28px;
      padding:28px 0;
    }
    .purple-wrap{
      display:grid;
      grid-template-columns:1.15fr .85fr;
      gap:26px;
      align-items:center;
    }
    .purple-title{
      font-size:1.4rem;
      font-weight:800;
      margin-bottom:10px;
    }
    .purple-text{
      font-size:.9rem;
      line-height:1.7;
      opacity:.96;
      max-width:520px;
    }
    .purple-chip-row{
      display:flex;
      flex-wrap:wrap;
      gap:8px;
      margin-top:10px;
    }
    .purple-chip{
      font-size:.75rem;
      padding:4px 10px;
      border-radius:999px;
      border:1px solid rgba(191,219,254,.6);
      background:rgba(15,23,42,.45);
    }
    .btn-light{
      display:inline-block;
      margin-top:18px;
      padding:10px 16px;
      border-radius:14px;
      background:#ffffff;
      color:#4C1D95;
      text-decoration:none;
      font-size:.85rem;
      font-weight:700;
      box-shadow:0 14px 30px rgba(15,23,42,.55);
    }
    .purple-image{
      border-radius:26px;
      overflow:hidden;
      background:#F9FAFB;
      box-shadow:0 18px 40px rgba(15,23,42,.55);
    }
    .purple-image img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
    }

    /* ========== STEPS ========== */
    .steps-section{
      background:#F4F6FF;
      padding:32px 0 30px;
    }
    .steps-title{
      text-align:center;
      font-size:1.25rem;
      font-weight:800;
      color:#111827;
      margin-bottom:6px;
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
      border:1px solid #E5E7EB;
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
      box-shadow:0 10px 22px rgba(107,67,186,.5);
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

    /* ========== JOIN US ========== */
    .join-section{
      padding:30px 0 28px;
    }
    .join-grid{
      display:grid;
      grid-template-columns:1.05fr .95fr;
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
      margin-bottom:14px;
      max-width:480px;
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
      box-shadow:0 12px 28px rgba(107,67,186,.55);
    }
    .join-image{
      border-radius:26px;
      overflow:hidden;
      background:#F9FAFB;
      box-shadow:0 16px 34px rgba(15,23,42,.16);
    }
    .join-image img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
    }

    /* ========== FOOTER ========== */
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

    /* ========== RESPONSIVE ========== */
    @media (max-width:1024px){
      .footer-grid{grid-template-columns:1.6fr 1.4fr;}
    }
    @media (max-width:880px){
      .purple-wrap,
      .join-grid{
        grid-template-columns:1fr;
      }
      .footer-grid{grid-template-columns:1fr 1fr;}
    }
    @media (max-width:640px){
      .nav-wrap{gap:12px;}
      .nav-links{display:none;}
      .hero-shell{border-radius:22px;height:280px;}
      .hero-inner-content{padding:0 16px;}
      .hero-lines{font-size:1.4rem;}
      .steps-grid{grid-template-columns:1fr;}
      .footer-grid{grid-template-columns:1fr;}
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
      position:relative; /* buat badge */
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
      border:2px solid #ffffff;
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

      <div class="nav-right">
        <nav class="nav-links">
          <a href="{{ route('catalog.user') }}" class="active">Beranda</a>
          <a href="{{ route('shop.index') }}">Produk</a>
          <a href="{{ route('company') }}#tentang">Tentang Kami</a>
        </nav>

        <div class="nav-icons">
          @auth
            <a class="icon-btn" href="{{ route('notifications.index') }}">
              <i class="bi bi-bell"></i>
            </a>
          @endauth

          @php
            $cartCount = auth()->check()
                ? auth()->user()->cartItems()->sum('qty')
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

  <main>
    {{-- HERO BANNER --}}
    <section class="hero-wrap">
      <div class="container">
        <div class="hero-shell">
          <div class="hero-slides">
            <div
              class="hero-slide is-active"
              data-idx="0"
              style="background-image:url('{{ asset('images/Pradita.png') }}');"
            ></div>
            <div
              class="hero-slide"
              data-idx="1"
              style="background-image:url('{{ asset('images/Keranjang.png') }}');"
            ></div>
            <div
              class="hero-slide"
              data-idx="2"
              style="background-image:url('{{ asset('images/Store.png') }}');"
            ></div>
          </div>

          <div class="hero-overlay"></div>

          <div class="hero-inner">
            <div class="hero-inner-content">
              <div class="hero-chip">
                <span class="hero-chip-dot"></span>
                <span id="hero-chip-text"></span>
              </div>
              <div class="hero-lines" id="hero-title"></div>
              <p class="hero-sub" id="hero-sub"></p>
            </div>
          </div>

          <div class="hero-dots">
            <span class="hero-dot is-active" data-target="0"></span>
            <span class="hero-dot" data-target="1"></span>
            <span class="hero-dot" data-target="2"></span>
          </div>
        </div>
      </div>
    </section>

    {{-- CATEGORY STRIP (3 KARTU DENGAN FOTO) --}}
    <section class="category-section">
      <div class="container">
        <div class="category-shell">
          <div class="category-row">
            @php
              $selected = $selectedCategory ?? request('category');
            @endphp

            <a
              href="{{ route('catalog.user', array_filter(['category' => 'fashion','q' => $q ?? null])) }}"
              class="cat-card cat-fashion {{ $selected === 'fashion' ? 'active' : '' }}"
            >
              <span class="cat-icon">
                <img src="{{ asset('images/Fashion & Stuff.png') }}" alt="Fashion &amp; Stuff">
              </span>
              <div class="cat-label">
                <span class="title">Fashion &amp; Stuff</span>
                <span class="sub">Merch, apparel, aksesoris</span>
              </div>
            </a>

            <a
              href="{{ route('catalog.user', array_filter(['category' => 'food','q' => $q ?? null])) }}"
              class="cat-card cat-food {{ $selected === 'food' ? 'active' : '' }}"
            >
              <span class="cat-icon">
                <img src="{{ asset('images/Food & Drinks.png') }}" alt="Food &amp; Drinks">
              </span>
              <div class="cat-label">
                <span class="title">Food &amp; Drinks</span>
                <span class="sub">Snack, minuman, kopi</span>
              </div>
            </a>

            <a
              href="{{ route('catalog.user', array_filter(['category' => 'service','q' => $q ?? null])) }}"
              class="cat-card cat-service {{ $selected === 'service' ? 'active' : '' }}"
            >
              <span class="cat-icon">
                <img src="{{ asset('images/Service & Others.png') }}" alt="Service &amp; Others">
              </span>
              <div class="cat-label">
                <span class="title">Service &amp; Others</span>
                <span class="sub">Jasa desain, event, dll.</span>
              </div>
            </a>
          </div>
        </div>
      </div>
    </section>

    {{-- PRODUK UNGGULAN --}}
    <section class="section" id="produk-unggulan">
      <div class="container">
        <div class="section-header">
          <div>
            <div class="section-title">Produk Unggulan Kami</div>
            <div class="section-sub">
              Koleksi pilihan dari berbagai toko mahasiswa. Dipilih berdasarkan performa dan potensi.
            </div>
          </div>
          <a href="{{ route('shop.index') }}" class="section-link">
            Lihat semua produk →
          </a>
        </div>

        @if($featuredProducts->isEmpty())
          <p style="font-size:.85rem;color:#6B7280;">
            Belum ada produk unggulan untuk saat ini. Produk akan muncul di sini setelah ada penjualan & rating yang cukup.
          </p>
        @else
          <div class="products-grid">
            @foreach($featuredProducts as $product)
              @php
                  $imageUrl = $product->image_url;
              @endphp
              <a href="{{ route('shop.show', $product->id) }}" class="product-card">
                <div class="product-thumb">
                  @if($imageUrl)
                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}">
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
            Show Your Creativity, Make It Real With Campify
          </div>
          <p class="purple-text">
            Campify hadir sebagai ruang aman bagi mahasiswa Pradita University untuk
            menguji ide, memasarkan karya, dan membangun brand pribadi.
            Bukan sekadar jualan, tapi latihan nyata menghadapi dunia bisnis.
          </p>
          <div class="purple-chip-row">
            <span class="purple-chip">Branding dan positioning</span>
            <span class="purple-chip">Pengalaman transaksi nyata</span>
            <span class="purple-chip">Kolaborasi lintas jurusan</span>
          </div>
          <a href="{{ route('company') }}#tentang" class="btn-light">Get to Know Us!</a>
        </div>
        <div class="purple-image">
          <img src="{{ asset('images/baju.png') }}" alt="Produk kreatif mahasiswa">
        </div>
      </div>
    </section>

    {{-- LANGKAH-LANGKAH --}}
    <section class="steps-section">
      <div class="container">
        <div class="steps-title">Langkah–Langkah Memulai di Campify</div>
        <p class="steps-sub">
          Kami ingin prosesnya simple tapi terarah. Ikuti alur ini supaya perjalananmu di Campify
          nggak sekadar coba-coba, tapi bisa jadi fondasi bisnis jangka panjang.
        </p>

        <div class="steps-grid">
          <div class="step-card">
            <div class="step-icon"><i class="bi bi-bag-plus"></i></div>
            <div class="step-title">Create Your Showcase</div>
            <div class="step-text">
              Kemas karyamu dengan foto yang proper, deskripsi yang jelas, dan harga yang masuk akal.
            </div>
          </div>

          <div class="step-card">
            <div class="step-icon"><i class="bi bi-people-fill"></i></div>
            <div class="step-title">Connect with Campus Community</div>
            <div class="step-text">
              Manfaatkan jaringan kampus untuk promosi, kolaborasi, dan mengumpulkan feedback langsung.
            </div>
          </div>

          <div class="step-card">
            <div class="step-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="step-title">Grow Your Impact</div>
            <div class="step-text">
              Pantau respon, perbaiki produk, dan jadikan Campify sebagai starting point portofolio bisnismu.
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- JOIN US --}}
    <section class="join-section">
      <div class="container join-grid">
        <div class="join-image">
          <img src="{{ asset('images/Mahasiswa.png') }}" alt="Mahasiswa membawa paket belanja">
        </div>
        <div>
          <div class="join-text-title">
            Join us and bring your creativity to the next level!
          </div>
          <div class="join-text-body">
            Mau mulai dari jualan kecil-kecilan atau serius bangun brand, Campify bisa jadi
            sandbox aman buatmu. Di sini kamu belajar jualan, komunikasi, hingga mengelola ekspektasi pelanggan.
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

  {{-- SCRIPT: dropdown profile, logout modal, hero slider --}}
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

      /* HERO SLIDER */
      const slides       = document.querySelectorAll('.hero-slide');
      const dots         = document.querySelectorAll('.hero-dot');
      const heroTitle    = document.getElementById('hero-title');
      const heroSub      = document.getElementById('hero-sub');
      const heroChipText = document.getElementById('hero-chip-text');

      const heroCopy = [
        {
          chip: 'Temukan Produk Unik Kampus',
          title: 'Dari merch, snack, sampai jasa.<br>Semua karya mahasiswa, semua di satu tempat.',
          sub: 'Scroll katalog, filter sesuai kebutuhan, dan dukung langsung bisnis sampingan teman kampusmu.'
        },
        {
          chip: 'Belanja Aman & Relevan',
          title: 'Semua produk terkurasi untuk mahasiswa.<br>Nggak asal murah, tapi relevan buat hidup kampusmu.',
          sub: 'Dari kebutuhan harian sampai event kampus, pilih produk berdasarkan rating, penjualan, dan rekomendasi komunitas.'
        },
        {
          chip: 'Siap Jualan di Campify?',
          title: 'Punya karya, resep, atau jasa?<br>Ubah jadi bisnis yang bisa berkembang dari kampus.',
          sub: 'Buka toko online pertama kamu, uji ide produk, dan bangun brand personal lewat pengalaman jual–beli yang nyata.'
        }
      ];

      function applyCopy(idx) {
        if (!heroTitle || !heroSub || !heroChipText) return;
        const data = heroCopy[idx] || heroCopy[0];
        heroChipText.textContent = data.chip;
        heroTitle.innerHTML      = data.title;
        heroSub.textContent      = data.sub;
      }

      if (slides.length > 0) {
        let current = 0;
        applyCopy(0);

        function goTo(idx) {
          slides[current].classList.remove('is-active');
          dots[current].classList.remove('is-active');
          current = idx;
          slides[current].classList.add('is-active');
          dots[current].classList.add('is-active');
          applyCopy(current);
        }

        dots.forEach((dot, i) => {
          dot.addEventListener('click', () => goTo(i));
        });

        setInterval(function () {
          const next = (current + 1) % slides.length;
          goTo(next);
        }, 6000);
      }
    });
  </script>
</body>
</html>
