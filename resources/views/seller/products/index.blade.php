{{-- resources/views/seller/products/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Campify Seller | Produk</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    :root{
      --brand:#8B1874;
      --brand-soft:#FDE7F7;
      --brand-dark:#5B0C4D;
      --sidebar-bg:#ffffff;
      --sidebar-active:#F7D4F2;
      --sidebar-hover:#F4F4FF;
      --bg-main:#EAF7FF;
      --card-bg:#ffffff;
      --text-main:#111827;
      --muted:#6B7280;
      --line:#E5E7EB;
    }

    *{box-sizing:border-box;margin:0;padding:0;}

    body{
      font-family:'Poppins',system-ui,-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
      background:radial-gradient(circle at top left,#FDF2FF 0,#EAF7FF 45%,#E3F3FF 100%);
      min-height:100vh;
      color:var(--text-main);
    }

    a{text-decoration:none;color:inherit;}

    .seller-shell{
      min-height:100vh;
      display:flex;
      flex-direction:column;
    }

    /* ========== TOP NAVBAR (SAMA DASHBOARD) ========== */
    .seller-topbar{
      height:72px;
      padding:0 32px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      background:#ffffff;
      box-shadow:0 2px 10px rgba(15,23,42,.06);
      position:sticky;
      top:0;
      z-index:40;
    }

    .topbar-left{
      display:flex;
      align-items:center;
      gap:12px;
    }

    .topbar-brand{
      display:flex;
      align-items:center;
      gap:10px;
    }

    .topbar-logo-img{
      height:40px;
      width:auto;
      display:block;
    }

    .topbar-brand-title{
      font-weight:800;
      font-size:1.2rem;
      color:var(--brand-dark);
      line-height:1.1;
    }
    .topbar-brand-sub{
      font-size:.8rem;
      color:var(--muted);
      font-weight:500;
    }

    .topbar-right{
      display:flex;
      align-items:center;
      gap:18px;
    }
    .seller-small-pill{
      font-size:.8rem;
      padding:6px 12px;
      border-radius:999px;
      background:var(--brand-soft);
      color:var(--brand-dark);
      font-weight:600;
    }

    /* === PROFILE DROPDOWN – disamakan dengan dashboard/chat === */
    .seller-user-dropdown{
      position:relative;
    }
    .seller-user-chip{
      display:flex;
      align-items:center;
      gap:8px;
      padding:6px 10px;
      border-radius:999px;
      border:1px solid var(--line);
      background:#F9FAFB;
      font-size:.85rem;
      font-weight:500;
      cursor:pointer;
    }
    .seller-user-icon{
      width:28px;
      height:28px;
      border-radius:999px;
      background:#EEF2FF;
      display:grid;
      place-items:center;
      color:#4B5563;
    }

    .seller-dropdown-menu{
      position:absolute;
      right:0;
      top:calc(100% + 10px);
      min-width:200px;
      background:#ffffff;
      border-radius:16px;
      padding:4px;
      border:1px solid #E5E7EB;
      box-shadow:0 18px 40px rgba(15,23,42,.16);
      font-size:.85rem;
      z-index:50;
    }

    .dropdown-item{
      display:flex;
      align-items:center;
      gap:8px;
      width:100%;
      padding:8px 12px;
      margin:2px 2px;
      border:none;
      background:transparent;
      font-family:inherit;
      font-size:.85rem;
      color:#111827;
      text-align:left;
      text-decoration:none;
      cursor:pointer;
      border-radius:12px;
      transition:background .15s ease, color .15s ease;
    }
    .dropdown-item i{
      font-size:1rem;
      flex-shrink:0;
    }

    /* item pertama (Profil) highlight lembut */
    .dropdown-item:first-child{
      background:#EEF2FF;
      font-weight:600;
    }

    .dropdown-item:hover:not(.dropdown-logout){
      background:#EEF2FF;
    }

    .dropdown-separator{
      height:1px;
      background:#E5E7EB;
      margin:4px 6px;
    }
    .dropdown-logout{
      color:#DC2626;
      font-weight:500;
    }
    .dropdown-logout i{
      color:#DC2626;
    }
    .dropdown-item.dropdown-logout:hover{
      background:#FEE2E2;
      color:#B91C1C;
    }
    .dropdown-item.dropdown-logout:hover i{
      color:#B91C1C;
    }

    /* MAIN AREA: sidebar + content */
    .seller-main{
      display:flex;
      flex:1;
      padding:24px 24px 32px;
      gap:24px;
    }

    /* SIDEBAR */
    .seller-sidebar{
      width:230px;
      background:var(--sidebar-bg);
      border-radius:28px;
      box-shadow:0 18px 45px rgba(15,23,42,.08);
      padding:22px 18px 22px;
      display:flex;
      flex-direction:column;
      gap:18px;
    }
    .sidebar-title{
      font-weight:700;
      font-size:1rem;
      margin-bottom:6px;
      color:#111827;
    }
    .sidebar-nav{
      display:flex;
      flex-direction:column;
      gap:8px;
    }
    .sidebar-link{
      display:flex;
      align-items:center;
      gap:10px;
      padding:10px 12px;
      border-radius:999px;
      font-size:.9rem;
      color:#111827;
      transition:background .16s ease, transform .12s ease;
    }
    .sidebar-link i{
      font-size:1.1rem;
    }
    .sidebar-link:hover{
      background:var(--sidebar-hover);
      transform:translateY(-1px);
    }
    .sidebar-link.active{
      background:var(--sidebar-active);
      color:var(--brand-dark);
      font-weight:600;
    }

    /* CONTENT WRAPPER */
    .seller-content{
      flex:1;
      border-radius:32px;
      padding:22px 24px 28px;
      background:linear-gradient(180deg,#EAF7FF 0,#F7FBFF 40%,#FFFFFF 100%);
      box-shadow:0 20px 48px rgba(15,23,42,.12);
      display:flex;
      flex-direction:column;
      gap:18px;
    }

    .content-header{
      display:flex;
      justify-content:space-between;
      align-items:flex-end;
      gap:12px;
    }
    .content-title{
      font-size:1.4rem;
      font-weight:800;
      color:#111827;
    }
    .content-sub{
      font-size:.85rem;
      color:var(--muted);
    }

    /* CARDS TOP */
    .stat-row{
      display:grid;
      grid-template-columns:repeat(3,minmax(0,1fr));
      gap:16px;
      margin-top:6px;
    }
    .stat-card{
      background:var(--card-bg);
      border-radius:22px;
      box-shadow:0 10px 28px rgba(15,23,42,.08);
      padding:14px 16px 14px;
      display:flex;
      gap:10px;
      align-items:flex-start;
    }
    .stat-icon{
      width:38px;
      height:38px;
      border-radius:14px;
      display:grid;
      place-items:center;
      background:var(--brand-soft);
      color:var(--brand-dark);
      font-size:1.3rem;
    }
    .stat-body{
      flex:1;
    }
    .stat-label{
      font-size:.8rem;
      color:var(--muted);
      margin-bottom:2px;
      font-weight:500;
    }
    .stat-value{
      font-size:1.4rem;
      font-weight:800;
      color:#111827;
      line-height:1.2;
    }
    .stat-extra{
      font-size:.78rem;
      color:var(--muted);
      margin-top:2px;
    }

    /* TOOLBAR */
    .product-toolbar{
      margin-top:10px;
      display:flex;
      justify-content:space-between;
      gap:14px;
      align-items:center;
      flex-wrap:wrap;
    }
    .search-box{
      display:flex;
      align-items:center;
      gap:8px;
      padding:8px 14px;
      border-radius:999px;
      background:#ffffff;
      border:1.4px solid var(--line);
      min-width:260px;
      flex:1;
      max-width:420px;
    }
    .search-box i{
      color:var(--muted);
      font-size:1rem;
    }
    .search-box input{
      border:none;
      outline:none;
      background:transparent;
      flex:1;
      font-family:inherit;
      font-size:.9rem;
      color:#111827;
    }
    .search-box input::placeholder{
      color:#9CA3AF;
    }

    .toolbar-right{
      display:flex;
      align-items:center;
      gap:10px;
      flex-wrap:wrap;
    }
    .sort-label{
      font-size:.78rem;
      color:var(--muted);
    }
    .btn-sort{
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#ffffff;
      padding:6px 10px;
      font-size:.78rem;
      display:inline-flex;
      align-items:center;
      gap:6px;
      cursor:pointer;
    }
    .btn-primary{
      border:none;
      border-radius:999px;
      background:var(--brand);
      color:#fff;
      font-size:.85rem;
      font-weight:600;
      padding:9px 18px;
      display:inline-flex;
      align-items:center;
      gap:8px;
      cursor:pointer;
      box-shadow:0 10px 26px rgba(139,24,116,.4);
      transition:transform .12s ease, box-shadow .12s ease, filter .12s ease;
      white-space:nowrap;
    }
    .btn-primary:hover{
      transform:translateY(-1px);
      box-shadow:0 14px 34px rgba(139,24,116,.5);
      filter:brightness(1.03);
    }

    /* TABLE WRAPPER */
    .product-table-card{
      margin-top:10px;
      background:#ffffff;
      border-radius:24px;
      box-shadow:0 16px 40px rgba(15,23,42,.08);
      padding:16px 18px 18px;
      flex:1;
      display:flex;
      flex-direction:column;
      min-height:260px;
    }

    .table-header{
      font-size:.9rem;
      font-weight:600;
      margin-bottom:10px;
      color:#111827;
    }

    .table-responsive{
      width:100%;
      overflow-x:auto;
      border-radius:16px;
      border:1px solid #E5E7EB;
    }
    table{
      width:100%;
      border-collapse:collapse;
      font-size:.85rem;
      background:#ffffff;
    }
    thead{
      background:#F3F4FF;
    }
    th,td{
      padding:10px 12px;
      text-align:left;
      border-bottom:1px solid #F3F4F6;
      white-space:nowrap;
    }
    th{
      font-weight:600;
      color:#6B7280;
      font-size:.8rem;
    }
    td{
      color:#111827;
      font-size:.83rem;
    }

    .product-name{
      font-weight:600;
      margin-bottom:2px;
    }
    .product-meta{
      font-size:.75rem;
      color:#9CA3AF;
    }
    .price-text{
      font-weight:600;
    }
    .badge-category{
      display:inline-flex;
      align-items:center;
      padding:4px 8px;
      border-radius:999px;
      font-size:.75rem;
      background:#EEF2FF;
      color:#4F46E5;
      font-weight:500;
    }

    .badge-stock-ok{
      border-radius:999px;
      padding:4px 10px;
      font-size:.75rem;
      background:#DCFCE7;
      color:#15803D;
      font-weight:500;
      display:inline-block;
    }
    .badge-stock-low{
      border-radius:999px;
      padding:4px 10px;
      font-size:.75rem;
      background:#FEF3C7;
      color:#B45309;
      font-weight:500;
      display:inline-block;
    }
    .badge-stock-empty{
      border-radius:999px;
      padding:4px 10px;
      font-size:.75rem;
      background:#FEE2E2;
      color:#B91C1C;
      font-weight:500;
      display:inline-block;
    }

    /* Kolom aksi */
    .col-actions{
      text-align:center;
      width:110px;
    }

    .action-buttons{
      display:flex;
      align-items:center;
      justify-content:center;
      gap:8px;
    }
    .icon-btn{
      width:28px;
      height:28px;
      border-radius:50%;
      display:grid;
      place-items:center;
      border:none;
      background:#F3F4FF;
      color:#6366F1;
      cursor:pointer;
      font-size:1rem;
      transition:background .15s ease, transform .12s ease, box-shadow .12s ease;
    }
    .icon-btn:hover{
      background:#E0E7FF;
      transform:translateY(-1px);
      box-shadow:0 8px 16px rgba(15,23,42,.12);
    }
    .icon-btn.delete{
      background:#FEF2F2;
      color:#DC2626;
    }
    .icon-btn.delete:hover{
      background:#FEE2E2;
      box-shadow:0 8px 18px rgba(220,38,38,.35);
    }

    .empty-state{
      padding:30px 16px;
      text-align:center;
      font-size:.9rem;
      color:var(--muted);
    }

    .pagination-wrapper{
      margin-top:10px;
      display:flex;
      justify-content:flex-end;
    }

    /* ========== MODAL DELETE PRODUK ========== */
    .modal-backdrop{
      position:fixed;
      inset:0;
      background:rgba(15,23,42,.45);
      display:flex;
      align-items:center;
      justify-content:center;
      z-index:60;
      opacity:0;
      pointer-events:none;
      transition:opacity .18s ease;
    }
    .modal-backdrop.is-open{
      opacity:1;
      pointer-events:auto;
    }
    .modal-card{
      width:100%;
      max-width:360px;
      background:#ffffff;
      border-radius:22px;
      padding:18px 18px 16px;
      box-shadow:0 24px 50px rgba(15,23,42,.38);
      position:relative;
      overflow:hidden;
    }
    .modal-card::before{
      content:"";
      position:absolute;
      inset:0;
      background:
        radial-gradient(circle at 0 0, rgba(248,113,113,.14), transparent 60%),
        radial-gradient(circle at 100% 0, rgba(236,72,153,.14), transparent 60%);
      opacity:.85;
      pointer-events:none;
      z-index:-1;
    }
    .modal-icon{
      width:40px;
      height:40px;
      border-radius:999px;
      display:flex;
      align-items:center;
      justify-content:center;
      background:rgba(248,113,113,.08);
      border:1px solid rgba(239,68,68,.45);
      color:#DC2626;
      font-size:1.2rem;
      margin-bottom:8px;
    }
    .modal-title{
      margin:0 0 4px;
      font-size:1rem;
      font-weight:700;
      color:#111827;
    }
    .modal-text{
      margin:0 0 10px;
      font-size:.86rem;
      color:#6B7280;
    }
    .modal-meta{
      font-size:.78rem;
      color:#6B7280;
      background:#F9FAFB;
      border-radius:12px;
      padding:6px 8px;
      border:1px dashed #E5E7EB;
      margin-bottom:10px;
    }
    .modal-actions{
      display:flex;
      justify-content:flex-end;
      gap:8px;
      margin-top:4px;
    }
    .btn-modal-ghost{
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
      padding:6px 14px;
      font-size:.8rem;
      font-weight:500;
      color:#4B5563;
      cursor:pointer;
    }
    .btn-modal-danger{
      border-radius:999px;
      border:none;
      padding:6px 14px;
      font-size:.8rem;
      font-weight:600;
      cursor:pointer;
      background:#E11D48;
      color:#ffffff;
      box-shadow:0 12px 26px rgba(225,29,72,.55);
      display:inline-flex;
      align-items:center;
      gap:6px;
    }
    .btn-modal-danger i{
      font-size:.9rem;
    }

    @media (max-width:1024px){
      .seller-main{
        flex-direction:column;
      }
      .seller-sidebar{
        width:100%;
        flex-direction:row;
        align-items:center;
        justify-content:flex-start;
        overflow-x:auto;
      }
      .sidebar-nav{
        flex-direction:row;
        flex:1;
      }
      .sidebar-link{
        white-space:nowrap;
      }
    }
    @media (max-width:768px){
      .seller-topbar{
        padding:0 16px;
      }
      .seller-main{
        padding:18px 12px 24px;
      }
      .seller-content{
        padding:18px 16px 20px;
      }
      .stat-row{
        grid-template-columns:1fr;
      }
    }
  </style>
</head>
<body>
<div class="seller-shell">

  {{-- TOP BAR --}}
  <header class="seller-topbar">
    <div class="topbar-left">
      <a href="{{ route('company') }}" class="topbar-brand">
        <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify" class="topbar-logo-img">
        <div>
          <div class="topbar-brand-title">Campify</div>
          <div class="topbar-brand-sub">Where Campus Meets Creativity</div>
        </div>
      </a>
    </div>

    <div class="topbar-right">
      <span class="seller-small-pill">Seller Dashboard</span>

      <div class="seller-user-dropdown">
        <button type="button" class="seller-user-chip" id="user-menu-toggle">
          <div class="seller-user-icon">
            <i class="bi bi-person-fill"></i>
          </div>
          <span>{{ auth()->user()->name ?? 'Seller' }}</span>
          <i class="bi bi-caret-down-fill" style="font-size:.7rem;"></i>
        </button>

        <div class="seller-dropdown-menu" id="user-menu" hidden>
          {{-- Profil --}}
          <a href="{{ route('profile.edit') }}" class="dropdown-item">
            <i class="bi bi-person"></i>
            <span>Profil</span>
          </a>

          {{-- Kembali ke mode user biasa --}}
          <a href="{{ route('company') }}" class="dropdown-item">
            <i class="bi bi-arrow-left-circle"></i>
            <span>Login menjadi User</span>
          </a>

          <div class="dropdown-separator"></div>

          {{-- Logout --}}
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item dropdown-logout">
              <i class="bi bi-box-arrow-right"></i>
              <span>Keluar</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <div class="seller-main">
    {{-- SIDEBAR --}}
    <aside class="seller-sidebar">
      <div class="sidebar-title">Menu</div>
      <nav class="sidebar-nav">
        <a href="{{ route('seller.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
          <i class="bi bi-speedometer2"></i>
          <span>Dashboard</span>
        </a>

        <a href="{{ route('seller.products.index') }}"
           class="sidebar-link {{ request()->routeIs('seller.products.*') ? 'active' : '' }}">
          <i class="bi bi-box-seam"></i>
          <span>Produk</span>
        </a>

        <a href="{{ route('seller.orders.index') }}"
           class="sidebar-link {{ request()->routeIs('seller.orders.*') ? 'active' : '' }}">
          <i class="bi bi-receipt"></i>
          <span>Pesanan</span>
        </a>

        <a href="{{ route('seller.chat.index') }}"
           class="sidebar-link {{ request()->routeIs('seller.chat.*') ? 'active' : '' }}">
          <i class="bi bi-chat-dots"></i>
          <span>Chat</span>
        </a>
      </nav>
    </aside>

    {{-- MAIN CONTENT --}}
    <section class="seller-content">
      @php
        $stats = $stats ?? [
          'sold_this_month' => 0,
          'active_products' => $store?->products()->where('is_active', true)->count() ?? 0,
          'out_of_stock'    => $store?->products()->where('stock', '<=', 0)->count() ?? 0,
        ];
      @endphp

      <div class="content-header">
        <div>
          <h1 class="content-title">Produk</h1>
          <p class="content-sub">
            Kelola produk di toko
            {{ $store?->name ? '“'.$store->name.'”' : '' }}.
          </p>
        </div>
      </div>

      {{-- STAT CARDS --}}
      <div class="stat-row">
        <div class="stat-card">
          <div class="stat-icon">
            <i class="bi bi-cart-check"></i>
          </div>
          <div class="stat-body">
            <div class="stat-label">Produk Terjual</div>
            <div class="stat-value">
              {{ number_format($stats['sold_this_month'] ?? 0) }} <span style="font-size:.9rem;font-weight:600;">Unit</span>
            </div>
            <div class="stat-extra">Bulan ini</div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">
            <i class="bi bi-box-seam"></i>
          </div>
          <div class="stat-body">
            <div class="stat-label">Produk Aktif</div>
            <div class="stat-value">{{ number_format($stats['active_products'] ?? 0) }}</div>
            <div class="stat-extra">Produk yang dapat dibeli</div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">
            <i class="bi bi-exclamation-triangle"></i>
          </div>
          <div class="stat-body">
            <div class="stat-label">Produk Kosong</div>
            <div class="stat-value">{{ number_format($stats['out_of_stock'] ?? 0) }}</div>
            <div class="stat-extra">Perlu restock</div>
          </div>
        </div>
      </div>

      {{-- TOOLBAR --}}
      <div class="product-toolbar">
        <form class="search-box" method="GET" action="{{ route('seller.products.index') }}">
          <i class="bi bi-search"></i>
          <input
            type="search"
            name="q"
            value="{{ request('q') }}"
            placeholder="Search Produk..">
        </form>

        <div class="toolbar-right">
          <span class="sort-label">Sort by:</span>
          <button type="button" class="btn-sort">
            Default
            <i class="bi bi-sliders"></i>
          </button>

          <a href="{{ route('seller.products.create') }}" class="btn-primary">
            <i class="bi bi-plus-lg"></i>
            Tambah Produk
          </a>
        </div>
      </div>

      {{-- TABLE --}}
      <div class="product-table-card">
        <div class="table-header">Daftar Produk</div>

        <div class="table-responsive">
          @if($products->count())
            <table>
              <thead>
              <tr>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Keterangan</th>
                <th class="col-actions">Aksi</th>
              </tr>
              </thead>
              <tbody>
              @foreach($products as $product)
                @php
                  // Konsisten dengan katalog: pakai image_url dulu, lalu fallback ke kolom image (storage)
                  $productImageUrl = $product->image_url
                      ?: ($product->image ? asset('storage/'.$product->image) : null);
                @endphp

                <tr>
                  <td>
                    @if($productImageUrl)
                      <img src="{{ $productImageUrl }}"
                           alt="{{ $product->name }}"
                           style="width:46px;height:46px;border-radius:999px;object-fit:cover;">
                    @else
                      <div style="width:46px;height:46px;border-radius:999px;display:flex;align-items:center;justify-content:center;background:#E5E7EB;font-size:.7rem;color:#6B7280;">
                        No image
                      </div>
                    @endif
                  </td>
                  <td>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-meta">
                      {{ \Illuminate\Support\Str::limit($product->description, 40) }}
                    </div>
                  </td>
                  <td>
                    <div class="price-text">
                      Rp {{ number_format($product->price,0,',','.') }}
                    </div>
                  </td>
                  <td>
                    @if($product->category)
                      <span class="badge-category">{{ $product->category->name }}</span>
                    @else
                      <span class="product-meta">Tidak ada</span>
                    @endif
                  </td>
                  <td>
                    @php
                      $stock = $product->stock;
                    @endphp
                    @if($stock <= 0)
                      <span class="badge-stock-empty">Habis</span>
                    @elseif($stock <= 5)
                      <span class="badge-stock-low">{{ $stock }} pcs</span>
                    @else
                      <span class="badge-stock-ok">{{ $stock }} pcs</span>
                    @endif
                  </td>
                  <td>
                    <span class="product-meta">
                      {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                  </td>
                  <td class="col-actions">
                    <div class="action-buttons">
                      {{-- EDIT PRODUK --}}
                      <a href="{{ route('seller.products.edit', $product) }}"
                         class="icon-btn"
                         title="Edit produk">
                        <i class="bi bi-pencil-square"></i>
                      </a>

                      {{-- HAPUS PRODUK (BUKA MODAL) --}}
                      <button type="button"
                              class="icon-btn delete js-delete-product"
                              title="Hapus produk"
                              data-delete-url="{{ route('seller.products.destroy', $product) }}"
                              data-product-name="{{ $product->name }}">
                        <i class="bi bi-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              @endforeach
              </tbody>
            </table>
          @else
            <div class="empty-state">
              Belum ada produk di toko kamu. Yuk tambah produk pertama!
            </div>
          @endif
        </div>

        @if(method_exists($products, 'links'))
          <div class="pagination-wrapper">
            {{ $products->links() }}
          </div>
        @endif
      </div>
    </section>
  </div>
</div>

{{-- MODAL DELETE PRODUK --}}
<div class="modal-backdrop" id="product-delete-modal">
  <div class="modal-card">
    <div class="modal-icon">
      <i class="bi bi-trash3-fill"></i>
    </div>
    <h3 class="modal-title">Hapus produk dari toko?</h3>
    <p class="modal-text">
      Produk yang dihapus tidak akan muncul lagi di katalog pembeli.
      Tindakan ini tidak dapat dibatalkan.
    </p>
    <div class="modal-meta" id="product-delete-meta">
      {{-- Diisi via JavaScript: nama produk yang akan dihapus --}}
    </div>

    <div class="modal-actions">
      <button type="button" class="btn-modal-ghost" id="product-delete-cancel">Batal</button>
      <form method="POST" id="product-delete-form">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-modal-danger">
          <i class="bi bi-trash3"></i>
          <span>Ya, hapus</span>
        </button>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
      /* USER DROPDOWN */
      const toggle = document.getElementById('user-menu-toggle');
      const menu   = document.getElementById('user-menu');

      if (toggle && menu) {
        toggle.addEventListener('click', function (e) {
          e.stopPropagation();
          menu.hidden = !menu.hidden;
        });

        document.addEventListener('click', function () {
          if (!menu.hidden) menu.hidden = true;
        });
      }

      /* MODAL DELETE PRODUK */
      const deleteButtons = document.querySelectorAll('.js-delete-product');
      const deleteModal   = document.getElementById('product-delete-modal');
      const deleteCancel  = document.getElementById('product-delete-cancel');
      const deleteForm    = document.getElementById('product-delete-form');
      const deleteMeta    = document.getElementById('product-delete-meta');

      if (deleteButtons.length && deleteModal && deleteCancel && deleteForm && deleteMeta) {
        deleteButtons.forEach(function (btn) {
          btn.addEventListener('click', function () {
            const url   = this.dataset.deleteUrl;
            const name  = this.dataset.productName || 'produk ini';

            deleteForm.action = url;
            deleteMeta.textContent = 'Kamu akan menghapus produk: "' + name + '".';

            deleteModal.classList.add('is-open');
          });
        });

        deleteCancel.addEventListener('click', function () {
          deleteModal.classList.remove('is-open');
        });

        deleteModal.addEventListener('click', function (e) {
          if (e.target === deleteModal) {
            deleteModal.classList.remove('is-open');
          }
        });
      }
  });
</script>

</body>
</html>
