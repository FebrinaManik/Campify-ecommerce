{{-- resources/views/seller/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campify | Seller Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        :root{
            --brand:#8B1874;
            --brand-soft:#FDE7F7;
            --brand-dark:#5B0C4D;
            --bg-main:#EAF7FF;
            --card-bg:#ffffff;
            --text-main:#111827;
            --muted:#6B7280;
            --line:#E5E7EB;
        }

        *{box-sizing:border-box;margin:0;padding:0;}

        body{
            font-family:'Poppins',system-ui,-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
            background:radial-gradient(circle at top left,#FDF2FF 0,#EAF7FF 45%,#E3F2FF 100%);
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
            font-size:1.1rem;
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

        /* === PROFILE DROPDOWN (seller) === */
        .seller-user-dropdown{
            position:relative;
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

        /* item pertama (Profile) */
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

        /* ========== MAIN LAYOUT: SIDEBAR + CONTENT ========== */
        .seller-main{
            display:flex;
            flex:1;
            padding:24px 24px 32px;
            gap:24px;
        }

        .seller-sidebar{
            width:230px;
            background:#ffffff;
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
            background:#F4F4FF;
            transform:translateY(-1px);
        }
        .sidebar-link.active{
            background:#F7D4F2;
            color:var(--brand-dark);
            font-weight:600;
        }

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

        /* ========== KONTEN DASHBOARD ========== */

        .stat-row{
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:18px;
            margin-top:6px;
        }
        .stat-card{
            background:#ffffff;
            border-radius:22px;
            padding:14px 16px;
            box-shadow:0 16px 32px rgba(15,23,42,.07);
            display:flex;
            flex-direction:column;
            gap:4px;
        }
        .stat-top{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            margin-bottom:4px;
        }
        .stat-label{
            font-size:.78rem;
            font-weight:600;
            color:#6b7280;
        }
        .stat-icon{
            width:32px;
            height:32px;
            border-radius:13px;
            display:grid;
            place-items:center;
            font-size:1.1rem;
        }
        .stat-icon.orange{background:#FFF7ED;color:#f97316;}
        .stat-icon.blue{background:#EFF6FF;color:#2563eb;}
        .stat-icon.green{background:#ECFDF3;color:#16a34a;}
        .stat-icon.yellow{background:#FFFBEB;color:#eab308;}

        .stat-value{
            font-size:1.2rem;
            font-weight:800;
            color:#111827;
        }
        .stat-value span.small{
            font-size:.8rem;
            font-weight:600;
            margin-left:4px;
        }
        .stat-sub{
            font-size:.75rem;
            color:#9ca3af;
        }

        .row-2{
            display:grid;
            grid-template-columns:minmax(0,2.1fr) minmax(0,1.2fr);
            gap:18px;
        }
        .card{
            background:#ffffff;
            border-radius:22px;
            box-shadow:0 16px 32px rgba(15,23,42,.06);
            padding:14px 16px 16px;
        }
        .card-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:10px;
        }
        .card-title{
            font-size:.9rem;
            font-weight:700;
            color:#4b5563;
        }
        .card-tabs{
            display:flex;
            gap:6px;
        }
        .tab-pill{
            font-size:.7rem;
            padding:4px 8px;
            border-radius:999px;
            border:1px solid var(--line);
            color:#6b7280;
        }
        .tab-pill.active{
            background:var(--brand-soft);
            border-color:var(--brand-soft);
            color:var(--brand-dark);
        }

        /* grafik */
        .chart-wrapper{
            height:210px;
            border-radius:16px;
            background:radial-gradient(circle at top,#EEF2FF,#F9FAFB);
            padding:10px 12px;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .chart-wrapper canvas{
            width:100% !important;
            height:100% !important;
        }
        .chart-empty{
            font-size:.8rem;
            color:#9ca3af;
            text-align:center;
        }

        .best-list{
            display:flex;
            flex-direction:column;
            gap:8px;
        }
        .best-item{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
            padding:8px 10px;
            border-radius:14px;
            background:#F9FAFB;
        }
        .best-rank{
            width:24px;
            height:24px;
            border-radius:9px;
            background:#7E22CE;
            color:#fff;
            font-size:.75rem;
            display:grid;
            place-items:center;
            font-weight:700;
        }
        .best-info{flex:1;}
        .best-name{
            font-size:.82rem;
            font-weight:600;
            color:#111827;
        }
        .best-meta{
            font-size:.72rem;
            color:#9ca3af;
        }
        .best-price{
            font-size:.82rem;
            font-weight:600;
            color:#111827;
            white-space:nowrap;
        }
        .best-empty{
            font-size:.8rem;
            color:#9ca3af;
            margin-top:4px;
        }

        .row-3{
            display:grid;
            grid-template-columns:minmax(0,1.4fr) minmax(0,1.3fr);
            gap:18px;
        }
        .chat-body,
        .order-body{
            margin-top:6px;
            border-radius:16px;
            background:#F9FAFB;
            padding:10px 12px;
            min-height:90px;
            font-size:.78rem;
            color:#9ca3af;
        }

        .order-table{
            width:100%;
            border-collapse:collapse;
            font-size:.78rem;
        }
        .order-table th,
        .order-table td{
            padding:6px 6px;
        }
        .order-table th{
            text-align:left;
            color:#9ca3af;
            font-weight:600;
            border-bottom:1px solid #E5E7EB;
        }
        .order-table td{
            color:#4b5563;
            border-bottom:1px solid #F1F5F9;
        }
        .status-pill{
            padding:2px 8px;
            border-radius:999px;
            font-size:.7rem;
            font-weight:600;
            text-transform:capitalize;
        }
        .status-paid{background:#DCFCE7;color:#15803d;}
        .status-pending{background:#FEF9C3;color:#92400e;}
        .status-cancelled{background:#FEE2E2;color:#b91c1c;}

        .star-row{
            display:flex;
            align-items:center;
            gap:4px;
            margin-top:4px;
            font-size:.8rem;
            color:#9ca3af;
        }
        .star-row i{font-size:.9rem;}
        .star-filled{color:#facc15;}
        .star-empty{color:#e5e7eb;}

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
            .sidebar-link{white-space:nowrap;}

            .stat-row{
                grid-template-columns:repeat(2,minmax(0,1fr));
            }
            .row-2,
            .row-3{
                grid-template-columns:1fr;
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

                    {{-- Mode user biasa --}}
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

        {{-- KONTEN DASHBOARD --}}
        <section class="seller-content">

            <div class="content-header">
                <div>
                    <h1 class="content-title">Dashboard</h1>
                    <p class="content-sub">
                        Ringkasan performa toko {{ $store->name ?? 'Toko Anda' }}.
                    </p>
                </div>
            </div>

            {{-- BARIS STATISTIK ATAS --}}
            <div class="stat-row">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Total Penjualan</div>
                        <div class="stat-icon orange"><i class="bi bi-bag-check"></i></div>
                    </div>
                    <div class="stat-value">
                        {{ number_format($totalSold ?? 0, 0, ',', '.') }}
                        <span class="small">Unit</span>
                    </div>
                    <div class="stat-sub">Bulan ini</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Total Transaksi</div>
                        <div class="stat-icon blue"><i class="bi bi-receipt-cutoff"></i></div>
                    </div>
                    <div class="stat-value">
                        {{ number_format($totalTransactions ?? 0, 0, ',', '.') }}
                        <span class="small">TRX</span>
                    </div>
                    <div class="stat-sub">Bulan ini</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Total Penghasilan</div>
                        <div class="stat-icon green"><i class="bi bi-cash-stack"></i></div>
                    </div>
                    <div class="stat-value">
                        Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="stat-sub">Bulan ini (dibayar)</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Rata-rata Penilaian</div>
                        <div class="stat-icon yellow"><i class="bi bi-star-fill"></i></div>
                    </div>
                    <div class="stat-value">
                        {{ $avgRating !== null ? number_format($avgRating, 1, ',', '.') : '-' }}
                    </div>
                    <div class="star-row">
                        @php
                            $rounded = $avgRating ? round($avgRating) : 0;
                        @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $rounded ? 'bi-star-fill star-filled' : 'bi-star star-empty' }}"></i>
                        @endfor
                        <span>{{ $avgRating ? 'Dari beberapa ulasan' : 'Belum ada ulasan' }}</span>
                    </div>
                </div>
            </div>

            {{-- BARIS 2 --}}
            <div class="row-2">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Grafik Penjualan (7 hari)</div>
                        <div class="card-tabs">
                            <span class="tab-pill active">7 hari</span>
                            <span class="tab-pill">30 hari</span>
                            <span class="tab-pill">1 tahun</span>
                        </div>
                    </div>
                    <div class="chart-wrapper">
                        @php
                            $hasChartData = isset($salesChartValues) && collect($salesChartValues)->sum() > 0;
                        @endphp

                        @if($hasChartData)
                            <canvas id="salesChart"></canvas>
                        @else
                            <div class="chart-empty">
                                Belum ada data penjualan untuk 7 hari terakhir.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Produk Terlaris</div>
                    </div>
                    <div class="best-list">
                        @forelse($bestSellers ?? [] as $product)
                            <div class="best-item">
                                <div class="best-rank">{{ $loop->iteration }}</div>
                                <div class="best-info">
                                    <div class="best-name">{{ $product->name }}</div>
                                    <div class="best-meta">
                                        {{ $product->total_sold ?? 0 }} terjual
                                    </div>
                                </div>
                                <div class="best-price">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </div>
                            </div>
                        @empty
                            <p class="best-empty">Belum ada data penjualan produk.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- BARIS 3 --}}
            <div class="row-3">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Chat</div>
                    </div>
                    <div class="chat-body">
                        Fitur chat belum dihubungkan. Nantinya daftar percakapan dengan pembeli akan muncul di sini.
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Pesanan Terbaru</div>
                    </div>
                    <div class="order-body">
                        @if(isset($recentOrders) && $recentOrders->count())
                            <table class="order-table">
                                <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td>{{ $order->code }}</td>
                                        <td>{{ $order->created_at?->format('d M H:i') }}</td>
                                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td>
                                            @php
                                                $status = $order->status ?? 'pending';
                                                $class = match($status){
                                                    'paid','completed' => 'status-paid',
                                                    'cancelled' => 'status-cancelled',
                                                    default => 'status-pending',
                                                };
                                            @endphp
                                            <span class="status-pill {{ $class }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @else
                            Belum ada pesanan masuk.
                        @endif
                    </div>
                </div>
            </div>

        </section>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // dropdown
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

        // chart
        const canvas = document.getElementById('salesChart');
        if (canvas) {
            const ctx = canvas.getContext('2d');

            const labels = @json($salesChartLabels ?? []);
            const values = @json($salesChartValues ?? []);

            if (labels.length && values.length) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            tension: 0.35,
                            borderWidth: 2,
                            pointRadius: 3,
                            pointHoverRadius: 4,
                            borderColor: 'rgba(139,24,116,1)',
                            backgroundColor: 'rgba(139,24,116,0.08)',
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context){
                                        const v = context.parsed.y || 0;
                                        return v.toLocaleString('id-ID'); // tanpa "Rp"
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display:false }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    maxTicksLimit: 4,
                                    callback: function(value){
                                        return Number(value).toLocaleString('id-ID'); // tanpa "Rp"
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }
    });
</script>

</body>
</html>
