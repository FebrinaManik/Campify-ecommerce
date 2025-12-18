{{-- resources/views/catalog/products.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Semua Produk</title>

  {{-- Font & Icons --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    :root{
      --brand:#6B43BA; --brand-2:#521276; --text:#0F172A; --muted:#6B7280;
      --line:#DDE7F4; --bg1:#EAF2FF; --bg2:#F7FBFF;
      --yellow:#FACC15; --green:#22C55E; --purple:#8B5CF6;
      --danger:#F97373;
    }
    *{box-sizing:border-box}
    html,body{margin:0}
    body{
      font-family:'Poppins',sans-serif;
      color:var(--text);
      background:radial-gradient(circle at top left,#EEF2FF 0%,#F9FAFB 40%,#FFFFFF 100%);
    }
    .container{max-width:1160px;margin:0 auto;padding:0 18px}

    /* ========== NAVBAR (copy dari beranda) ========== */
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

    /* PROFILE DROPDOWN & LOGOUT */
    .profile-menu{position:relative;}
    .profile-toggle{cursor:pointer;background:transparent;}
    .profile-pop{
      position:absolute;
      right:0;
      top:calc(100% + 10px);
      width:210px;
      background:#fff;
      border-radius:18px;
      box-shadow:0 22px 48px rgba(15,23,42,.22);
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
    .profile-item:hover{background:#EEF2FF;}
    .profile-item-danger{color:#DC2626;}
    .profile-item-danger:hover{background:#FEF2F2;}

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

    /* ========== LAYOUT HALAMAN PRODUK ========== */
    .page-header{
      padding:22px 0 10px;
    }
    .page-title{
      font-size:1.4rem;
      font-weight:800;
      color:#111827;
      margin-bottom:4px;
    }
    .breadcrumb{
      font-size:.8rem;
      color:#9CA3AF;
    }
    .breadcrumb span{
      color:#6B7280;
    }

    .products-page{
      padding:6px 0 30px;
    }
    .products-layout{
      display:grid;
      grid-template-columns:260px minmax(0,1fr);
      gap:20px;
      align-items:flex-start;
    }

    /* ========== FILTERS (KIRI) ========== */
    .filters-panel{
      background:#ffffff;
      border-radius:20px;
      padding:14px 16px 16px;
      box-shadow:0 12px 30px rgba(15,23,42,.08);
      border:1px solid #E5E7EB;
      position:sticky;
      top:84px;
    }
    .filters-header{
      display:flex;
      align-items:center;
      justify-content:space-between;
      margin-bottom:10px;
    }
    .filters-title{
      font-size:.9rem;
      font-weight:700;
      color:#111827;
    }
    .filters-reset{
      font-size:.75rem;
      color:var(--danger);
      text-decoration:none;
    }

    .filter-group{
      margin-bottom:14px;
      border-top:1px dashed #E5E7EB;
      padding-top:10px;
    }
    .filter-group:first-of-type{
      border-top:none;
      padding-top:0;
    }
    .filter-label-row{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:6px;
    }
    .filter-label{
      font-size:.82rem;
      font-weight:600;
      color:#111827;
    }
    .filter-hint{
      font-size:.74rem;
      color:#9CA3AF;
    }

    .filter-search-box{
      display:flex;
      align-items:center;
      gap:6px;
      padding:6px 10px;
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
    }
    .filter-search-box input{
      border:none;
      outline:0;
      background:transparent;
      width:100%;
      font-size:.8rem;
    }
    .filter-search-box i{
      font-size:.9rem;
      color:#9CA3AF;
    }

    .price-input-row{
      display:flex;
      align-items:center;
      gap:6px;
      font-size:.78rem;
    }
    .price-input-row input{
      width:50%;
      border-radius:999px;
      border:1px solid #E5E7EB;
      padding:4px 8px;
      font-size:.78rem;
    }

    .filter-badges{
      display:flex;
      flex-wrap:wrap;
      gap:6px;
      margin-top:4px;
    }
    .filter-badge{
      border-radius:999px;
      padding:4px 9px;
      border:1px solid #E5E7EB;
      font-size:.75rem;
      color:#4B5563;
      background:#F9FAFB;
      cursor:pointer;
      display:inline-flex;
      align-items:center;
      gap:6px;
    }
    .filter-badge input{
      accent-color:var(--brand);
      width:12px;
      height:12px;
    }

    .filter-color-dots{
      display:flex;
      gap:8px;
      margin-top:4px;
      flex-wrap:wrap;
    }
    .filter-color{
      width:16px;
      height:16px;
      border-radius:999px;
      border:2px solid #E5E7EB;
      cursor:pointer;
      position:relative;
      overflow:hidden;
    }
    .filter-color input{
      position:absolute;
      inset:0;
      opacity:0;
      cursor:pointer;
    }

    .filters-actions{
      margin-top:8px;
      display:flex;
      gap:8px;
    }
    .btn-filter-apply{
      flex:1;
      border-radius:999px;
      border:none;
      background:var(--brand);
      color:#fff;
      font-size:.8rem;
      font-weight:600;
      padding:7px 10px;
      cursor:pointer;
      box-shadow:0 10px 24px rgba(107,67,186,.5);
    }
    .btn-filter-clear{
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
      font-size:.78rem;
      padding:7px 10px;
      color:#4B5563;
      text-decoration:none;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      white-space:nowrap;
    }

    /* ========== KONTEN KANAN ========== */
    .products-main{
      background:#ffffff;
      border-radius:22px;
      padding:14px 16px 18px;
      box-shadow:0 14px 34px rgba(15,23,42,.08);
      border:1px solid #E5E7EB;
    }

    .products-main-header{
      display:flex;
      justify-content:space-between;
      align-items:flex-end;
      gap:12px;
      margin-bottom:10px;
    }
    .products-main-title{
      font-size:1.05rem;
      font-weight:700;
      color:#111827;
    }
    .products-main-sub{
      font-size:.8rem;
      color:#6B7280;
    }
    .products-main-meta{
      font-size:.78rem;
      color:#9CA3AF;
      text-align:right;
    }

    /* strip kategori horizontal */
    .products-category-strip{
      display:flex;
      gap:10px;
      overflow-x:auto;
      padding:8px 0 10px;
      margin-bottom:6px;
    }
    .products-cat-pill{
      flex:0 0 auto;
      min-width:120px;
      border-radius:16px;
      padding:6px 10px;
      background:linear-gradient(135deg,#EEF2FF,#E0F2FE);
      border:1px solid #E5E7EB;
      display:flex;
      align-items:center;
      gap:8px;
      cursor:pointer;
      text-decoration:none;
      color:#111827;
      font-size:.8rem;
      font-weight:600;
    }
    .products-cat-pill span.tag{
      font-size:.7rem;
      font-weight:500;
      color:#6B7280;
    }
    .products-cat-icon{
      width:28px;
      height:28px;
      border-radius:12px;
      display:grid;
      place-items:center;
      background:#fff;
      font-size:1rem;
      color:var(--brand-2);
    }
    .products-cat-pill.active{
      border-color:var(--brand);
      box-shadow:0 10px 24px rgba(107,67,186,.25);
    }

    /* toolbar atas grid */
    .products-toolbar{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:10px;
      gap:10px;
      font-size:.78rem;
    }
    .products-toolbar-left{
      color:#6B7280;
    }
    .products-toolbar-right{
      display:flex;
      align-items:center;
      gap:10px;
    }
    .select-sort{
      border-radius:999px;
      border:1px solid #E5E7EB;
      padding:4px 10px;
      font-size:.78rem;
      color:#4B5563;
      background:#F9FAFB;
    }
    .view-toggle{
      display:flex;
      border-radius:999px;
      border:1px solid #E5E7EB;
      overflow:hidden;
    }
    .view-toggle button{
      border:none;
      background:transparent;
      padding:4px 8px;
      font-size:.9rem;
      cursor:pointer;
      color:#9CA3AF;
      display:flex;
      align-items:center;
      justify-content:center;
    }
    .view-toggle button.is-active{
      background:#fff;
      color:#4B5563;
    }

    /* GRID PRODUK – konsisten dengan beranda tapi lebih lapang */
    .products-grid{
      display:grid;
      grid-template-columns:repeat(4,minmax(0,1fr));
      gap:14px;
    }
    @media (max-width:1100px){
      .products-layout{
        grid-template-columns:220px minmax(0,1fr);
      }
      .products-grid{grid-template-columns:repeat(3,minmax(0,1fr));}
    }
    @media (max-width:880px){
      .products-layout{
        grid-template-columns:1fr;
      }
      .filters-panel{
        position:static;
        order:-1;
      }
      .products-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
    }
    @media (max-width:640px){
      .products-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
    }

    .product-card{
      border-radius:18px;
      background:#fff;
      border:1px solid #E5E7EB;
      overflow:hidden;
      box-shadow:0 10px 24px rgba(15,23,42,.04);
      display:flex;
      flex-direction:column;
      text-decoration:none;
      color:inherit;
      position:relative;
      transition:transform .16s ease, box-shadow .16s ease, border-color .16s ease;
    }
    .product-card:hover{
      transform:translateY(-2px);
      box-shadow:0 16px 36px rgba(15,23,42,.12);
      border-color:var(--brand);
    }
    .product-thumb{
      width:100%;
      height:150px;
      background:#F3F4F6;
      display:flex;
      align-items:center;
      justify-content:center;
      overflow:hidden;
      position:relative;
    }
    .product-thumb img{
      width:100%;
      height:100%;
      object-fit:cover;
    }
    .badge-strip{
      position:absolute;
      top:8px;
      left:8px;
      display:flex;
      gap:6px;
      flex-wrap:wrap;
    }
    .badge-pill{
      border-radius:999px;
      padding:2px 8px;
      font-size:.65rem;
      font-weight:600;
      color:#fff;
    }
    .badge-sale{background:var(--danger);}
    .badge-featured{background:var(--green);}
    .badge-new{background:var(--brand);}
    .product-body{
      padding:9px 10px 11px;
    }
    .product-name{
      font-size:.8rem;
      font-weight:600;
      margin-bottom:3px;
      min-height:32px;
    }
    .product-store{
      font-size:.72rem;
      color:#6B7280;
      margin-bottom:4px;
    }
    .product-price-row{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:6px;
    }
    .product-price{
      font-size:.86rem;
      font-weight:700;
      color:var(--brand-2);
    }
    .product-price-old{
      font-size:.7rem;
      color:#9CA3AF;
      text-decoration:line-through;
    }
    .product-rating{
      font-size:.7rem;
      color:#FACC15;
      display:flex;
      align-items:center;
      gap:2px;
    }
    .product-rating span.count{
      color:#9CA3AF;
    }

    .pagination-row{
      margin-top:16px;
      display:flex;
      justify-content:flex-end;
      font-size:.8rem;
    }
    .pagination-row .pagination{
      display:flex;
      list-style:none;
      gap:6px;
      padding:0;
      margin:0;
    }
    .pagination-row .pagination li a,
    .pagination-row .pagination li span{
      min-width:26px;
      height:26px;
      border-radius:999px;
      border:1px solid #E5E7EB;
      display:flex;
      align-items:center;
      justify-content:center;
      text-decoration:none;
      color:#4B5563;
      padding:0 8px;
    }
    .pagination-row .pagination li.active span{
      background:var(--brand);
      color:#fff;
      border-color:var(--brand);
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
      .footer-grid{grid-template-columns:1.6fr 1.4fr;}
    }
    @media (max-width:640px){
      .footer-grid{grid-template-columns:1fr;}
      .copyright{flex-direction:column;gap:6px;}
    }
  </style>
</head>
<body>
@php
  $cartCount = auth()->check()
      ? (auth()->user()->cartItems()->sum('qty') ?? 0)
      : 0;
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
        <form action="{{ route('catalog.products') }}">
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
          <a href="{{ route('catalog.products') }}" class="active">Produk</a>
          <a href="{{ route('company') }}#tentang">Tentang Kami</a>
        </nav>

        <div class="nav-icons">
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
    {{-- HEADER HALAMAN --}}
    <section class="page-header">
      <div class="container">
        <div class="page-title">Belanja di Campify</div>
        <div class="breadcrumb">
          <a href="{{ route('catalog.user') }}" style="text-decoration:none;color:#9CA3AF;">Beranda</a>
          &nbsp;/&nbsp;<span>Semua Produk</span>
        </div>
      </div>
    </section>

    {{-- LAYOUT PRODUK --}}
    <section class="products-page">
      <div class="container products-layout">
        {{-- FILTERS --}}
        <aside class="filters-panel">
          <form action="{{ route('catalog.products') }}" method="GET">
            <div class="filters-header">
              <div class="filters-title">Filter</div>
              <a href="{{ route('catalog.products') }}" class="filters-reset">Reset</a>
            </div>

            {{-- Search --}}
            <div class="filter-group">
              <div class="filter-label-row">
                <span class="filter-label">Cari Produk</span>
              </div>
              <div class="filter-search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama produk / toko" />
              </div>
            </div>

            {{-- Price --}}
            <div class="filter-group">
              <div class="filter-label-row">
                <span class="filter-label">Harga</span>
                <span class="filter-hint">Rp</span>
              </div>
              <div class="price-input-row">
                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min">
                <span>–</span>
                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max">
              </div>
            </div>

            {{-- Size (contoh, sesuaikan sendiri di controller) --}}
            @if(!empty($sizes ?? []))
              <div class="filter-group">
                <div class="filter-label-row">
                  <span class="filter-label">Ukuran</span>
                </div>
                <div class="filter-badges">
                  @foreach($sizes as $size)
                    @php
                      $checked = in_array($size, (array)request('sizes', []));
                    @endphp
                    <label class="filter-badge">
                      <input type="checkbox" name="sizes[]" value="{{ $size }}" {{ $checked ? 'checked' : '' }}>
                      <span>{{ $size }}</span>
                    </label>
                  @endforeach
                </div>
              </div>
            @endif

            {{-- Category --}}
            @if(!empty($categories ?? []))
              <div class="filter-group">
                <div class="filter-label-row">
                  <span class="filter-label">Kategori</span>
                </div>
                <div class="filter-badges">
                  @foreach($categories as $cat)
                    <label class="filter-badge">
                      <input
                        type="radio"
                        name="category"
                        value="{{ $cat->slug ?? $cat }}"
                        {{ (request('category') == ($cat->slug ?? $cat)) ? 'checked' : '' }}
                      >
                      <span>{{ $cat->name ?? ucfirst($cat) }}</span>
                    </label>
                  @endforeach
                </div>
              </div>
            @endif

            {{-- Tags --}}
            @if(!empty($tags ?? []))
              <div class="filter-group">
                <div class="filter-label-row">
                  <span class="filter-label">Tags</span>
                </div>
                <div class="filter-badges">
                  @foreach($tags as $tag)
                    @php
                      $checked = in_array($tag, (array)request('tags', []));
                    @endphp
                    <label class="filter-badge">
                      <input type="checkbox" name="tags[]" value="{{ $tag }}" {{ $checked ? 'checked' : '' }}>
                      <span>{{ $tag }}</span>
                    </label>
                  @endforeach
                </div>
              </div>
            @endif

            {{-- Colors (opsional) --}}
            @if(!empty($colors ?? []))
              <div class="filter-group">
                <div class="filter-label-row">
                  <span class="filter-label">Warna</span>
                </div>
                <div class="filter-color-dots">
                  @foreach($colors as $colorKey => $colorHex)
                    <label class="filter-color" style="background:{{ $colorHex }}">
                      <input
                        type="radio"
                        name="color"
                        value="{{ $colorKey }}"
                        {{ request('color') == $colorKey ? 'checked' : '' }}
                      >
                    </label>
                  @endforeach
                </div>
              </div>
            @endif

            <div class="filters-actions">
              <button type="submit" class="btn-filter-apply">Terapkan</button>
              <a href="{{ route('catalog.products') }}" class="btn-filter-clear">Bersihkan</a>
            </div>
          </form>
        </aside>

        {{-- KONTEN UTAMA --}}
        <div class="products-main">
          <div class="products-main-header">
            <div>
              <div class="products-main-title">Semua Produk</div>
              <div class="products-main-sub">
                Jelajahi karya mahasiswa: merch, makanan, hingga jasa kreatif – semua di satu tempat.
              </div>
            </div>
            <div class="products-main-meta">
              @if($products->total())
                Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }}
                dari {{ $products->total() }} produk
              @else
                Belum ada produk yang cocok
              @endif
            </div>
          </div>

          {{-- strip kategori --}}
          <div class="products-category-strip">
            <a href="{{ route('catalog.products', array_merge(request()->except('page'), ['category' => 'fashion'])) }}"
               class="products-cat-pill {{ request('category') === 'fashion' ? 'active' : '' }}">
              <div class="products-cat-icon"><i class="bi bi-bag-heart"></i></div>
              <div>
                <div>Fashion & Stuff</div>
                <span class="tag">Merch, apparel, aksesoris</span>
              </div>
            </a>
            <a href="{{ route('catalog.products', array_merge(request()->except('page'), ['category' => 'food'])) }}"
               class="products-cat-pill {{ request('category') === 'food' ? 'active' : '' }}">
              <div class="products-cat-icon"><i class="bi bi-cup-hot"></i></div>
              <div>
                <div>Food & Drinks</div>
                <span class="tag">Snack, minuman, kopi</span>
              </div>
            </a>
            <a href="{{ route('catalog.products', array_merge(request()->except('page'), ['category' => 'service'])) }}"
               class="products-cat-pill {{ request('category') === 'service' ? 'active' : '' }}">
              <div class="products-cat-icon"><i class="bi bi-tools"></i></div>
              <div>
                <div>Service & Others</div>
                <span class="tag">Jasa desain, event, dll.</span>
              </div>
            </a>
          </div>

          {{-- toolbar --}}
          <div class="products-toolbar">
            <div class="products-toolbar-left">
              @if($products->total())
                Filter aktif: {{ collect(request()->except('page'))->filter()->count() ?: '0' }}
              @endif
            </div>
            <div class="products-toolbar-right">
              <select name="sort" class="select-sort"
                      onchange="window.location=this.value;">
                @php
                  $base = request()->except(['page','sort']);
                  $makeUrl = function($sort) use ($base){
                    return route('catalog.products', array_merge($base,['sort'=>$sort]));
                  };
                  $sort = request('sort','latest');
                @endphp
                <option value="{{ $makeUrl('latest') }}" {{ $sort==='latest'?'selected':'' }}>Terbaru</option>
                <option value="{{ $makeUrl('popular') }}" {{ $sort==='popular'?'selected':'' }}>Terpopuler</option>
                <option value="{{ $makeUrl('price_low') }}" {{ $sort==='price_low'?'selected':'' }}>Harga: Rendah &rarr; Tinggi</option>
                <option value="{{ $makeUrl('price_high') }}" {{ $sort==='price_high'?'selected':'' }}>Harga: Tinggi &rarr; Rendah</option>
              </select>

              <div class="view-toggle">
                <button type="button" class="is-active">
                  <i class="bi bi-grid-3x3-gap"></i>
                </button>
                <button type="button">
                  <i class="bi bi-list-ul"></i>
                </button>
              </div>
            </div>
          </div>

          {{-- GRID PRODUK --}}
          @if($products->isEmpty())
            <p style="font-size:.85rem;color:#6B7280;margin-top:10px;">
              Belum ada produk yang cocok dengan filter / kata kunci yang kamu gunakan.
            </p>
          @else
            <div class="products-grid">
              @foreach($products as $product)
                @php
                  $storeName   = optional($product->store)->name ?? 'Toko Mahasiswa';
                  $isFeatured  = $product->is_featured ?? false;
                  $discount    = $product->discount_percentage ?? null;
                  $rating      = $product->avg_rating ?? null;
                  $ratingCount = $product->rating_count ?? null;
                @endphp
                <a href="{{ route('shop.show', $product->id) }}" class="product-card">
                  <div class="product-thumb">
                    {{-- LOGIKA GAMBAR: gunakan accessor image_url agar konsisten --}}
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">

                    <div class="badge-strip">
                      @if($isFeatured)
                        <span class="badge-pill badge-featured">Featured</span>
                      @endif
                      @if($discount)
                        <span class="badge-pill badge-sale">-{{ $discount }}%</span>
                      @endif
                      @if(($product->created_at ?? now())->gt(now()->subDays(7)))
                        <span class="badge-pill badge-new">New</span>
                      @endif
                    </div>
                  </div>
                  <div class="product-body">
                    <div class="product-name" title="{{ $product->name }}">
                      {{ \Illuminate\Support\Str::limit($product->name, 42) }}
                    </div>
                    <div class="product-store">
                      {{ $storeName }}
                    </div>
                    <div class="product-price-row">
                      <div>
                        <div class="product-price">
                          Rp {{ number_format($product->price,0,',','.') }}
                        </div>
                        @if(!empty($product->original_price) && $product->original_price > $product->price)
                          <div class="product-price-old">
                            Rp {{ number_format($product->original_price,0,',','.') }}
                          </div>
                        @endif
                      </div>
                      @if($rating)
                        <div class="product-rating">
                          <i class="bi bi-star-fill"></i>
                          <span>{{ number_format($rating,1) }}</span>
                          @if($ratingCount)
                            <span class="count">({{ $ratingCount }})</span>
                          @endif
                        </div>
                      @endif
                    </div>
                  </div>
                </a>
              @endforeach
            </div>
          @endif

          {{-- PAGINATION --}}
          @if($products instanceof \Illuminate\Contracts\Pagination\Paginator && $products->hasPages())
            <div class="pagination-row">
              {{ $products->onEachSide(1)->links() }}
            </div>
          @endif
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
          <li><a href="{{ route('catalog.products') }}">Produk Terbaru</a></li>
          <li><a href="{{ route('catalog.products') }}">Produk Populer</a></li>
          <li><a href="{{ route('catalog.products') }}">Kategori</a></li>
          <li><a href="{{ route('catalog.products') }}">Semua Produk</a></li>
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
      /* dropdown profile */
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

      /* logout modal */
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
