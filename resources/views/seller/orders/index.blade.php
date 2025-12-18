{{-- resources/views/seller/orders/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Campify Seller | Pesanan</title>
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

        /* ========== TOP NAVBAR ========== */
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

        /* === PROFILE DROPDOWN === */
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

        /* STAT CARDS */
        .stat-row{
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:16px;
            margin-top:10px;
        }
        .stat-card{
            background:var(--card-bg);
            border-radius:22px;
            box-shadow:0 10px 28px rgba(15,23,42,.08);
            padding:14px 16px 14px;
        }
        .stat-label{
            font-size:.8rem;
            font-weight:600;
            color:#4B5563;
        }
        .stat-value{
            margin-top:4px;
            font-size:1.5rem;
            font-weight:800;
            color:#111827;
        }
        .stat-sub{
            margin-top:4px;
            font-size:.78rem;
            color:var(--muted);
        }
        .stat-icon{
            float:right;
            width:32px;
            height:32px;
            border-radius:12px;
            display:grid;
            place-items:center;
            font-size:1.1rem;
        }
        .icon-new{background:#EEF2FF;color:#4F46E5;}
        .icon-processing{background:#FEF3C7;color:#B45309;}
        .icon-shipped{background:#DCFCE7;color:#15803D;}
        .icon-cancelled{background:#FEE2E2;color:#B91C1C;}

        /* TOOLBAR SEARCH & SORT */
        .order-toolbar{
            margin-top:16px;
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
            gap:12px;
            flex-wrap:wrap;
            font-size:.8rem;
        }
        .sort-label{
            color:var(--muted);
        }
        .btn-sort, .btn-export{
            border-radius:999px;
            border:1px solid #E5E7EB;
            background:#ffffff;
            padding:6px 11px;
            font-size:.78rem;
            display:inline-flex;
            align-items:center;
            gap:6px;
            cursor:pointer;
        }
        .btn-export i{
            font-size:.95rem;
        }

        /* TABLE */
        .orders-card{
            margin-top:12px;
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
            overflow-y:visible;
            border-radius:16px;
            border:1px solid #E5E7EB;
            position:relative;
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

        .empty-state{
            padding:30px 16px;
            text-align:center;
            font-size:.9rem;
            color:var(--muted);
        }

        /* ========= STATUS BADGE ========= */
        .status-pill{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:4px 10px;
            border-radius:999px;
            font-size:.75rem;
            font-weight:600;
            border:1px solid transparent;
            cursor:pointer;
            transition:background .15s ease, border-color .15s ease, color .15s ease, opacity .15s ease;
            background:#EEF2FF;
            color:#4F46E5;
        }
        .status-pill i{
            font-size:.85rem;
        }
        .status-new{
            background:#EEF2FF;
            color:#4F46E5;
            border-color:#C7D2FE;
        }
        .status-processing{
            background:#FFF7ED;
            color:#C05621;
            border-color:#FED7AA;
        }
        .status-shipped{
            background:#ECFDF3;
            color:#15803D;
            border-color:#BBF7D0;
        }
        .status-cancelled{
            background:#FEF2F2;
            color:#B91C1C;
            border-color:#FCA5A5;
        }
        .status-completed{
            background:#EEF2FF;
            color:#1D4ED8;
            border-color:#BFDBFE;
        }

        /* ========= GLOBAL STATUS DROPDOWN (KELUAR TABEL) ========= */
        .status-menu-layer{
            position:fixed;
            inset:0;
            z-index:60;
            pointer-events:none;
        }
        .status-menu-layer[hidden]{
            display:none;
        }
        .status-menu-layer.is-open{
            pointer-events:auto;
        }

        .status-menu-card{
            position:absolute;
            min-width:190px;
            background:#ffffff;
            border-radius:14px;
            border:1px solid #E5E7EB;
            box-shadow:0 18px 40px rgba(15,23,42,.20);
            padding:6px 4px 8px;
            transform:translateX(-50%);
        }

        .status-menu-header{
            padding:4px 10px 6px;
            font-size:.72rem;
            color:#9CA3AF;
        }

        .status-option{
            width:100%;
            display:flex;
            align-items:center;
            gap:8px;
            padding:6px 10px;
            border-radius:10px;
            border:none;
            background:transparent;
            cursor:pointer;
            font-size:.78rem;
            font-family:inherit;
            color:#4B5563;
            text-align:left;
            transition:background .12s ease, transform .12s ease;
        }
        .status-option:hover{
            background:#F9FAFB;
            transform:translateY(-1px);
        }
        .status-option.is-active{
            font-weight:600;
        }

        .status-color-dot{
            width:9px;
            height:9px;
            border-radius:999px;
        }
        .status-color-processing{ background:#F97316; }
        .status-color-cancelled{ background:#EF4444; }
        .status-color-shipped{ background:#22C55E; }
        .status-color-completed{ background:#3B82F6; }

        .pagination-wrapper{
            margin-top:12px;
        }

        /* ===== Campify Pagination (SCOPED) ===== */
        .campify-pag{ margin-top:0; }
        .campify-pag__inner{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            padding:10px 12px;
            border-radius:18px;
            border:1px solid #E5E7EB;
            background:linear-gradient(145deg, rgba(249,250,255,.92), rgba(238,242,255,.88));
            box-shadow:0 16px 34px rgba(15,23,42,.06);
            backdrop-filter:blur(10px);
        }
        .campify-pag__info{
            font-size:.82rem;
            color:#6B7280;
            white-space:nowrap;
        }
        .campify-pag__controls{
            display:flex;
            align-items:center;
            gap:10px;
            flex-wrap:wrap;
            justify-content:flex-end;
        }
        .campify-pag__btn{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:8px 12px;
            border-radius:999px;
            border:1px solid #E5E7EB;
            background:rgba(255,255,255,.92);
            color:#374151;
            font-size:.82rem;
            font-weight:600;
            text-decoration:none;
            box-shadow:0 10px 22px rgba(15,23,42,.05);
            transition:transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .campify-pag__btn i{
            font-size:1rem;
            line-height:1;
        }
        .campify-pag__btn:hover{
            transform:translateY(-1px);
            box-shadow:0 14px 30px rgba(15,23,42,.08);
            border-color:#D1D5DB;
        }
        .campify-pag__btn.is-disabled{
            opacity:.55;
            cursor:not-allowed;
            box-shadow:none;
        }
        .campify-pag__pages{
            display:flex;
            align-items:center;
            gap:6px;
            padding:4px 6px;
            border-radius:999px;
            border:1px solid #E5E7EB;
            background:rgba(255,255,255,.72);
        }
        .campify-pag__page{
            width:34px;
            height:34px;
            border-radius:999px;
            display:grid;
            place-items:center;
            font-size:.82rem;
            font-weight:700;
            color:#374151;
            text-decoration:none;
            border:1px solid transparent;
            transition:background .18s ease, transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .campify-pag__page:hover{
            background:var(--brand-soft);
            border-color:rgba(139,24,116,.28);
            transform:translateY(-1px);
            box-shadow:0 10px 22px rgba(139,24,116,.16);
        }
        .campify-pag__page.is-active{
            background:var(--brand-dark);
            color:#fff;
            border-color:var(--brand-dark);
            box-shadow:0 14px 30px rgba(91,12,77,.28);
            transform:none;
        }
        .campify-pag__dot{
            padding:0 6px;
            color:#9CA3AF;
            font-weight:700;
        }
        @media (max-width:720px){
            .campify-pag__inner{ flex-direction:column; align-items:stretch; }
            .campify-pag__controls{ justify-content:space-between; }
            .campify-pag__info{ white-space:normal; }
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
                grid-template-columns:repeat(2,minmax(0,1fr));
            }
        }
        @media (max-width:640px){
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
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="bi bi-person"></i>
                        <span>Profil</span>
                    </a>

                    <a href="{{ route('company') }}" class="dropdown-item">
                        <i class="bi bi-arrow-left-circle"></i>
                        <span>Login menjadi User</span>
                    </a>

                    <div class="dropdown-separator"></div>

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
                $stats = $stats ?? ['new'=>0,'processing'=>0,'shipped'=>0,'cancelled'=>0];
                $today = now()->format('d/m/Y');
            @endphp

            <div class="content-header">
                <div>
                    <h1 class="content-title">Pesanan</h1>
                    <p class="content-sub">
                        Kelola pesanan yang masuk ke toko
                        {{ $store?->name ? '“'.$store->name.'”' : '' }}.
                    </p>
                </div>
            </div>

            {{-- STAT KOTAK ATAS --}}
            <div class="stat-row">
                <div class="stat-card">
                    <div class="stat-icon icon-new">
                        <i class="bi bi-basket3-fill"></i>
                    </div>
                    <div class="stat-label">Pesanan Baru</div>
                    <div class="stat-value">{{ $stats['new'] ?? 0 }}</div>
                    <div class="stat-sub">Hari ini ({{ $today }})</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-processing">
                        <i class="bi bi-bag-check"></i>
                    </div>
                    <div class="stat-label">Diproses</div>
                    <div class="stat-value">{{ $stats['processing'] ?? 0 }}</div>
                    <div class="stat-sub">Hari ini ({{ $today }})</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-shipped">
                        <i class="bi bi-send-check"></i>
                    </div>
                    <div class="stat-label">Dikirim ke Pembeli</div>
                    <div class="stat-value">{{ $stats['shipped'] ?? 0 }}</div>
                    <div class="stat-sub">Hari ini ({{ $today }})</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-cancelled">
                        <i class="bi bi-x-octagon"></i>
                    </div>
                    <div class="stat-label">Dibatalkan</div>
                    <div class="stat-value">{{ $stats['cancelled'] ?? 0 }}</div>
                    <div class="stat-sub">Hari ini ({{ $today }})</div>
                </div>
            </div>

            {{-- TOOLBAR --}}
            <div class="order-toolbar">
                <form class="search-box" method="GET" action="{{ route('seller.orders.index') }}">
                    <i class="bi bi-search"></i>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search ?? '' }}"
                        placeholder="Search Pesanan..">
                </form>

                <div class="toolbar-right">
                    <span class="sort-label">Sort by:</span>
                    <button type="button" class="btn-sort">
                        {{ ($sort ?? 'latest') === 'latest' ? 'Pesanan Terbaru' : 'Pesanan Terlama' }}
                        <i class="bi bi-sliders"></i>
                    </button>

                    <button type="button" class="btn-export">
                        Export Table
                        <i class="bi bi-box-arrow-up-right"></i>
                    </button>
                </div>
            </div>

            {{-- TABLE PESANAN --}}
            <div class="orders-card">
                <div class="table-header">Daftar Pesanan</div>

                <div class="table-responsive">
                    @if($orders->count())
                        <table>
                            <thead>
                            <tr>
                                <th>No Order</th>
                                <th>Pelanggan</th>
                                <th>Produk</th>
                                <th>Total Harga</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($orders as $order)
                                @php
                                    $items = $order->items;
                                    $firstProduct = $items->first()?->product?->name;
                                    $extraCount   = max($items->count() - 1, 0);
                                    $productText  = $firstProduct
                                        ? $firstProduct . ($extraCount > 0 ? " (+{$extraCount})" : '')
                                        : '-';

                                    $qtyTotal = $items->sum('qty');

                                    $statusKey = $order->status ?? 'pending';
                                    $statusMap = [
                                        'pending'    => ['label' => 'Pesanan Baru',        'class' => 'status-new'],
                                        'processing' => ['label' => 'Diproses',            'class' => 'status-processing'],
                                        'shipped'    => ['label' => 'Dikirim ke Pembeli',  'class' => 'status-shipped'],
                                        'completed'  => ['label' => 'Pesanan Selesai',     'class' => 'status-completed'],
                                        'cancelled'  => ['label' => 'Dibatalkan',          'class' => 'status-cancelled'],
                                    ];
                                    $statusConf = $statusMap[$statusKey] ?? ['label'=>ucfirst($statusKey),'class'=>'status-new'];
                                @endphp

                                <tr>
                                    <td>{{ $order->code ?? ('ORD-'.$order->id) }}</td>
                                    <td>{{ $order->user?->name ?? '-' }}</td>
                                    <td>{{ $productText }}</td>
                                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>{{ $qtyTotal }}</td>
                                    <td>{{ $order->created_at?->format('d/m/Y') }}</td>
                                    <td>
                                        <button type="button"
                                                class="status-pill {{ $statusConf['class'] }} js-status-trigger"
                                                data-update-url="{{ route('seller.orders.updateStatus', $order) }}"

                                                data-current-status="{{ $statusKey }}">
                                            {{ $statusConf['label'] }}
                                            <i class="bi bi-chevron-down"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-state">
                            Belum ada pesanan untuk ditampilkan.
                        </div>
                    @endif
                </div>

                {{-- PAGINATION (FIX) --}}
                <div class="pagination-wrapper">
                    {{ $orders->onEachSide(1)->links('vendor.pagination.campify') }}
                </div>
            </div>
        </section>
    </div>
</div>

{{-- GLOBAL STATUS DROPDOWN (KELUAR TABLE, 1 SAJA) --}}
<div id="status-menu-layer" class="status-menu-layer" hidden>
    <div id="status-menu-card" class="status-menu-card">
        <div class="status-menu-header">
            Ubah status pesanan
        </div>

        <form method="POST" id="status-menu-form">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" id="status-menu-input" value="processing">

            <button type="button" class="status-option" data-status="processing">
                <span class="status-color-dot status-color-processing"></span>
                <span>Diproses</span>
            </button>

            <button type="button" class="status-option" data-status="shipped">
                <span class="status-color-dot status-color-shipped"></span>
                <span>Dikirim ke Pembeli</span>
            </button>

            <button type="button" class="status-option" data-status="completed">
                <span class="status-color-dot status-color-completed"></span>
                <span>Pesanan Selesai</span>
            </button>

            <button type="button" class="status-option" data-status="cancelled">
                <span class="status-color-dot status-color-cancelled"></span>
                <span>Dibatalkan</span>
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    /* USER DROPDOWN */
    const userToggle = document.getElementById('user-menu-toggle');
    const userMenu   = document.getElementById('user-menu');

    if (userToggle && userMenu) {
        userToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            userMenu.hidden = !userMenu.hidden;
        });
    }

    function closeUserMenu() {
        if (userMenu && !userMenu.hidden) {
            userMenu.hidden = true;
        }
    }

    /* GLOBAL STATUS DROPDOWN (KELUAR TABLE) */
    const layer   = document.getElementById('status-menu-layer');
    const card    = document.getElementById('status-menu-card');
    const form    = document.getElementById('status-menu-form');
    const input   = document.getElementById('status-menu-input');
    const options = card.querySelectorAll('.status-option');
    let currentUrl  = null;

    const OFFSET_Y = 4;

    function openStatusMenu(trigger) {
        if (!layer || !card) return;

        const rect = trigger.getBoundingClientRect();

        const centerX = rect.left + rect.width / 2;
        const top     = rect.bottom + OFFSET_Y;

        card.style.left = centerX + 'px';
        card.style.top  = top + 'px';

        currentUrl = trigger.dataset.updateUrl || null;
        const currentStatus = trigger.dataset.currentStatus || 'pending';

        input.value = currentStatus;

        options.forEach(function (opt) {
            opt.classList.toggle('is-active', opt.dataset.status === currentStatus);
        });

        layer.hidden = false;
        layer.classList.add('is-open');
    }

    function closeStatusMenu() {
        if (!layer) return;
        layer.hidden = true;
        layer.classList.remove('is-open');
        currentUrl = null;
    }

    // klik pill di tabel
    document.querySelectorAll('.js-status-trigger').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            openStatusMenu(this);
        });
    });

    // klik opsi di dropdown
    options.forEach(function (opt) {
        opt.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            if (!currentUrl) return;

            const val = this.dataset.status;
            if (!val) return;

            input.value = val;
            form.action = currentUrl;
            form.submit();
        });
    });

    // klik di luar => tutup semuanya
    document.addEventListener('click', function () {
        closeUserMenu();
        closeStatusMenu();
    });

    // klik di dalam card jangan nutup
    if (card) {
        card.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }
});
</script>

</body>
</html>
