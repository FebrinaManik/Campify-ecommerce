{{-- resources/views/seller/chat/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campify | Seller Chat</title>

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

        /* === PROFILE DROPDOWN – sama dengan dashboard === */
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

        /* item pertama (Profile) highlight lembut */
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

        /* ========== KARTU STAT ========== */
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
        .stat-icon.blue{background:#EFF6FF;color:#2563eb;}
        .stat-icon.purple{background:#F3E8FF;color:#7C3AED;}
        .stat-icon.green{background:#ECFDF3;color:#16a34a;}
        .stat-icon.orange{background:#FFF7ED;color:#f97316;}

        .stat-value{
            font-size:1.2rem;
            font-weight:800;
            color:#111827;
        }
        .stat-sub{
            font-size:.75rem;
            color:#9ca3af;
        }

        /* ========== GENERIC CARD ========== */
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

        /* ========== CHAT LAYOUT ========== */
        .chat-layout{
            display:grid;
            grid-template-columns:minmax(0,1.1fr) minmax(0,2fr);
            gap:18px;
            margin-top:4px;
        }

        /* LIST CONVERSATION */
        .conv-search{
            display:flex;
            align-items:center;
            gap:8px;
            padding:7px 10px;
            border-radius:999px;
            border:1px solid #E5E7EB;
            background:#F9FAFB;
            font-size:.8rem;
            margin-bottom:10px;
        }
        .conv-search i{
            color:#9CA3AF;
        }
        .conv-search input{
            border:none;
            outline:none;
            background:transparent;
            width:100%;
            font-family:inherit;
            font-size:.8rem;
            color:#111827;
        }

        .conv-list{
            max-height:360px;
            overflow-y:auto;
            display:flex;
            flex-direction:column;
            gap:6px;
        }
        .conv-item{
            display:flex;
            align-items:center;
            gap:10px;
            padding:8px 10px;
            border-radius:16px;
            cursor:pointer;
            transition:background .12s ease, transform .12s ease;
        }
        .conv-item:hover{
            background:#F4F4FF;
            transform:translateY(-1px);
        }
        .conv-item.active{
            background:#F7D4F2;
        }
        .conv-avatar{
            width:34px;
            height:34px;
            border-radius:50%;
            background:#E5E7EB;
            display:grid;
            place-items:center;
            font-size:.85rem;
            font-weight:600;
            color:#4B5563;
        }
        .conv-main{
            flex:1;
            min-width:0;
        }
        .conv-name{
            font-size:.82rem;
            font-weight:600;
            color:#111827;
        }
        .conv-last{
            font-size:.72rem;
            color:#9ca3af;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }
        .conv-meta{
            text-align:right;
            font-size:.7rem;
            color:#9ca3af;
        }
        .conv-unread-pill{
            display:inline-block;
            padding:2px 6px;
            border-radius:999px;
            background:#EF4444;
            color:#fff;
            font-size:.7rem;
            font-weight:600;
            margin-top:4px;
        }

        /* CHAT WINDOW */
        .chat-window{
            display:flex;
            flex-direction:column;
            height:100%;
            min-height:320px;
        }
        .chat-header-info{
            display:flex;
            align-items:center;
            gap:10px;
        }
        .chat-header-name{
            font-size:.9rem;
            font-weight:600;
        }
        .chat-header-sub{
            font-size:.75rem;
            color:#9ca3af;
        }

        .chat-messages{
            margin-top:8px;
            padding:10px 8px;
            border-radius:16px;
            background:#F9FAFB;
            flex:1;
            display:flex;
            flex-direction:column;
            gap:6px;
            overflow-y:auto;
            font-size:.8rem;
        }
        .msg-row{
            display:flex;
        }
        .msg-row.me{
            justify-content:flex-end;
        }
        .msg-bubble{
            max-width:72%;
            padding:7px 10px;
            border-radius:14px;
            background:#E5E7EB;
            color:#111827;
        }
        .msg-row.me .msg-bubble{
            background:#F7D4F2;
            color:#111827;
        }
        .msg-meta{
            margin-top:2px;
            font-size:.68rem;
            color:#9ca3af;
        }
        .msg-row.me .msg-meta{
            text-align:right;
        }

        .chat-input-wrap{
            margin-top:10px;
            display:flex;
            align-items:center;
            gap:8px;
        }
        .chat-input{
            flex:1;
            border-radius:999px;
            border:1px solid #E5E7EB;
            background:#ffffff;
            padding:8px 12px;
            font-size:.8rem;
            outline:none;
            font-family:inherit;
        }
        .chat-send-btn{
            border:none;
            border-radius:999px;
            background:var(--brand);
            color:#ffffff;
            padding:8px 14px;
            font-size:.8rem;
            font-weight:600;
            display:inline-flex;
            align-items:center;
            gap:6px;
            cursor:pointer;
            box-shadow:0 10px 22px rgba(139,24,116,.4);
        }

        .chat-empty{
            flex:1;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            text-align:center;
            font-size:.85rem;
            color:#9ca3af;
            gap:6px;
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
            .sidebar-link{white-space:nowrap;}

            .stat-row{
                grid-template-columns:repeat(2,minmax(0,1fr));
            }
            .chat-layout{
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

    @php
        $store = $store ?? (auth()->user()->store ?? null);

        $stats = array_merge([
            'total'        => 0,
            'unread'       => 0,
            'today'        => 0,
            'avg_response' => null,
        ], is_array($stats ?? null) ? ($stats ?? []) : []);

        $avgResponse  = $stats['avg_response'] ?? null;
        $conversations = $conversations ?? collect();
    @endphp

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

        {{-- KONTEN CHAT --}}
        <section class="seller-content">

            <div class="content-header">
                <div>
                    <h1 class="content-title">Chat</h1>
                    <p class="content-sub">
                        Kelola percakapan dengan pembeli untuk
                        {{ $store?->name ? 'toko “'.$store->name.'”.' : 'toko kamu.' }}
                    </p>
                </div>
            </div>

            {{-- STAT ATAS --}}
            <div class="stat-row">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Total Percakapan</div>
                        <div class="stat-icon blue"><i class="bi bi-people"></i></div>
                    </div>
                    <div class="stat-value">{{ $stats['total'] }}</div>
                    <div class="stat-sub">Sejak toko berdiri</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Belum Dibaca</div>
                        <div class="stat-icon purple"><i class="bi bi-envelope-open"></i></div>
                    </div>
                    <div class="stat-value">{{ $stats['unread'] }}</div>
                    <div class="stat-sub">Pesan yang belum kamu respon</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Pesan Hari Ini</div>
                        <div class="stat-icon green"><i class="bi bi-chat-dots"></i></div>
                    </div>
                    <div class="stat-value">{{ $stats['today'] }}</div>
                    <div class="stat-sub">Dalam 24 jam terakhir</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Respons Rata-rata</div>
                        <div class="stat-icon orange"><i class="bi bi-stopwatch"></i></div>
                    </div>
                    <div class="stat-value">
                        {{ $avgResponse ? $avgResponse.' mnt' : '-' }}
                    </div>
                    <div class="stat-sub">Estimasi waktu balas pesan</div>
                </div>
            </div>

            {{-- LAYOUT CHAT: LIST & WINDOW --}}
            <div class="chat-layout">

                {{-- KIRI: LIST PERCAPAKAN --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Percakapan</div>
                    </div>

                    <div class="conv-search">
                        <i class="bi bi-search"></i>
                        <input type="search" placeholder="Cari pembeli / percakapan...">
                    </div>

                    <div class="conv-list">
                        @forelse($conversations as $conv)
                            <div class="conv-item {{ $loop->first ? 'active' : '' }}">
                                <div class="conv-avatar">
                                    {{ strtoupper(substr($conv->buyer_name,0,1)) }}
                                </div>
                                <div class="conv-main">
                                    <div class="conv-name">{{ $conv->buyer_name }}</div>
                                    <div class="conv-last">
                                        {{ $conv->last_message ?? '' }}
                                    </div>
                                </div>
                                <div class="conv-meta">
                                    <div>{{ optional($conv->last_at)->format('H:i') }}</div>
                                    @if(($conv->unread_count ?? 0) > 0)
                                        <div class="conv-unread-pill">{{ $conv->unread_count }}</div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="chat-empty" style="padding:16px 4px;">
                                <div><i class="bi bi-chat-dots" style="font-size:1.4rem;"></i></div>
                                <div>Belum ada percakapan dengan pembeli.</div>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- KANAN: WINDOW CHAT --}}
                <div class="card chat-window">
                    <div class="card-header">
                        <div class="chat-header-info">
                            <div class="conv-avatar" style="width:32px;height:32px;">
                                <i class="bi bi-person"></i>
                            </div>
                            <div>
                                <div class="chat-header-name">Pilih percakapan</div>
                                <div class="chat-header-sub">
                                    Daftar pesan akan muncul di sini.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="chat-messages">
                        <div class="chat-empty">
                            <i class="bi bi-chat-square-text" style="font-size:1.6rem;"></i>
                            <div>Pilih salah satu percakapan di kiri untuk mulai membalas pesan pembeli.</div>
                        </div>
                    </div>

                    <div class="chat-input-wrap">
                        <input type="text"
                               class="chat-input"
                               placeholder="Ketik pesan untuk pembeli... (belum terhubung backend)">
                        <button type="button" class="chat-send-btn">
                            <i class="bi bi-send"></i> Kirim
                        </button>
                    </div>
                </div>

            </div>
        </section>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('user-menu-toggle');
        const menu   = document.getElementById('user-menu');

        if (!toggle || !menu) return;

        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
            menu.hidden = !menu.hidden;
        });

        document.addEventListener('click', function () {
            if (!menu.hidden) menu.hidden = true;
        });
    });
</script>

</body>
</html>
