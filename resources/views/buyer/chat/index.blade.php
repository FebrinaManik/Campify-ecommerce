{{-- resources/views/buyer/chat/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Chat</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    :root{
      --brand:#6B43BA; --brand-2:#521276; --text:#0F172A; --muted:#6B7280;
      --line:#DDE7F4; --bg1:#EAF2FF; --bg2:#F7FBFF;
      --danger:#ef4444;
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
      background:rgba(255,255,255,.92);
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
      background:rgba(255,255,255,.92);
      border:1.6px solid var(--line);
      padding:8px 18px;
      border-radius:999px;
      width:100%;
      max-width:520px;
      box-shadow:0 10px 30px rgba(15,23,42,.06);
      backdrop-filter:blur(8px);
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
      background:transparent;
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
      background:rgba(255,255,255,.9);
      color:#374151;
      text-decoration:none;
      box-shadow:0 6px 16px rgba(15,23,42,.05);
      position:relative;
      backdrop-filter:blur(8px);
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

    /* DROPDOWN PROFILE */
    .profile-menu{position:relative;}
    .profile-toggle{cursor:pointer;background:transparent;}
    .profile-pop{
      position:absolute;
      right:0;
      top:calc(100% + 10px);
      width:210px;
      border-radius:18px;
      padding:6px 4px;
      background:linear-gradient(145deg,rgba(249,250,255,.96),rgba(238,242,255,.96));
      border:1px solid #E5E7FB;
      box-shadow:0 22px 48px rgba(15,23,42,.18);
      opacity:0;
      transform:translateY(-6px);
      pointer-events:none;
      transition:opacity .18s ease, transform .18s ease;
      z-index:40;
      backdrop-filter:blur(12px);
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

    /* CHAT PAGE */
    .chat-page{
      padding:18px 0 32px;
    }
    .chat-shell{
      border-radius:26px;
      background:linear-gradient(145deg,
        rgba(249,250,255,.82) 0%,
        rgba(255,255,255,.78) 45%,
        rgba(238,242,255,.85) 100%);
      box-shadow:0 18px 40px rgba(15,23,42,.05);
      padding:14px 16px 18px;
      backdrop-filter:blur(10px);
    }
    .chat-layout{
      display:grid;
      grid-template-columns:290px minmax(0,1fr);
      gap:16px;
      min-height:420px;
    }
    @media(max-width:880px){
      .chat-layout{
        grid-template-columns:1fr;
      }
    }

    /* SIDEBAR */
    .chat-sidebar{
      background:rgba(255,255,255,.88);
      border-radius:20px;
      border:1px solid #E5E7EB;
      box-shadow:0 14px 32px rgba(15,23,42,.04);
      display:flex;
      flex-direction:column;
      height:100%;
      max-height:540px;
      backdrop-filter:blur(10px);
    }
    .chat-sidebar-header{
      padding:10px 12px 8px;
      border-bottom:1px solid #E5E7EB;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:6px;
    }
    .chat-sidebar-title{
      font-size:1rem;
      font-weight:800;
    }
    .chat-sidebar-actions{
      display:flex;
      align-items:center;
      gap:6px;
    }
    .chat-icon-btn{
      width:30px;
      height:30px;
      border-radius:999px;
      border:1px solid #E5E7EB;
      display:grid;
      place-items:center;
      background:rgba(249,250,251,.9);
      cursor:pointer;
      font-size:.9rem;
      color:#4B5563;
      backdrop-filter:blur(8px);
    }
    .chat-search{
      padding:8px 10px;
      border-bottom:1px solid #E5E7EB;
    }
    .chat-search-inner{
      background:rgba(243,244,246,.88);
      border-radius:999px;
      display:flex;
      align-items:center;
      padding:6px 10px;
      gap:6px;
    }
    .chat-search-inner input{
      border:none;
      background:transparent;
      outline:none;
      width:100%;
      font:inherit;
      font-size:.82rem;
    }
    .chat-search-inner i{
      font-size:.85rem;
      color:#9CA3AF;
    }

    .chat-list{
      flex:1;
      overflow-y:auto;
      padding:6px 6px 6px;
      display:flex;
      flex-direction:column;
      gap:6px;
    }
    .chat-thread{
      border-radius:14px;
      padding:7px 9px;
      display:flex;
      align-items:flex-start;
      gap:8px;
      cursor:pointer;
      background:rgba(255,255,255,.9);
      border:1px solid transparent;
      transition:background .15s ease, box-shadow .15s ease, transform .15s ease, border-color .15s ease;
      backdrop-filter:blur(8px);
    }
    .chat-thread:hover{
      background:rgba(243,244,255,.9);
      border-color:#E5E7FB;
      box-shadow:0 10px 22px rgba(148,163,184,.3);
      transform:translateY(-1px);
    }
    .chat-thread.is-active{
      background:linear-gradient(135deg,rgba(238,242,255,.95),rgba(245,236,255,.95));
      border-color:#C4B5FD;
      box-shadow:0 12px 26px rgba(129,140,248,.35);
    }
    .chat-thread-link{
      display:flex;
      align-items:flex-start;
      gap:8px;
      text-decoration:none;
      color:inherit;
    }
    .chat-avatar{
      width:34px;
      height:34px;
      border-radius:999px;
      background:rgba(229,231,235,.96);
      flex-shrink:0;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:.8rem;
      font-weight:600;
      color:#4B5563;
    }
    .chat-main-text{
      flex:1;
      min-width:0;
    }
    .chat-main-line{
      display:flex;
      justify-content:space-between;
      gap:6px;
      align-items:baseline;
    }
    .chat-store-name{
      font-size:.85rem;
      font-weight:600;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }
    .chat-time{
      font-size:.72rem;
      color:#9CA3AF;
      white-space:nowrap;
    }
    .chat-last{
      margin-top:2px;
      font-size:.78rem;
      color:#6B7280;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }
    .chat-unread{
      margin-left:6px;
      padding:1px 6px;
      border-radius:999px;
      font-size:.7rem;
      font-weight:600;
      background:#EEF2FF;
      color:#4C1D95;
    }
    .chat-empty{
      font-size:.8rem;
      color:#9CA3AF;
      text-align:center;
      padding:12px 8px;
    }

    /* MAIN CHAT AREA */
    .chat-main{
      background:rgba(255,255,255,.9);
      border-radius:20px;
      border:1px solid #E5E7EB;
      box-shadow:0 16px 34px rgba(15,23,42,.05);
      display:flex;
      flex-direction:column;
      height:100%;
      min-height:320px;
      backdrop-filter:blur(10px);
    }
    .chat-main-header{
      padding:10px 14px;
      border-bottom:1px solid #E5E7EB;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:10px;
    }
    .chat-main-left{
      display:flex;
      align-items:center;
      gap:8px;
      min-width:0;
    }
    .chat-main-avatar{
      width:36px;
      height:36px;
      border-radius:999px;
      background:rgba(238,242,255,.95);
      display:flex;
      align-items:center;
      justify-content:center;
      color:#4C1D95;
      flex-shrink:0;
    }
    .chat-main-texts{
      display:flex;
      flex-direction:column;
      gap:2px;
      min-width:0;
    }
    .chat-main-name{
      font-size:.9rem;
      font-weight:600;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }
    .chat-main-sub{
      font-size:.76rem;
      color:#6B7280;
    }
    .chat-main-right{
      font-size:.75rem;
      color:#9CA3AF;
      display:flex;
      align-items:center;
      gap:8px;
    }

    .chat-main-body{
      flex:1;
      padding:16px 14px;
      background:
        radial-gradient(circle at top,rgba(238,242,255,.85) 0%,transparent 55%),
        rgba(255,255,255,.9);
      overflow:hidden;
      display:flex;
    }
    .chat-main-body--empty{
      align-items:center;
      justify-content:center;
    }
    .chat-main-body--conversation{
      align-items:stretch;
      justify-content:stretch;
    }

    .chat-empty-state{
      text-align:center;
      max-width:320px;
      margin:0 auto;
    }
    .chat-empty-title{
      font-size:1.1rem;
      font-weight:800;
      color:#7C3AED;
    }
    .chat-empty-text{
      font-size:.86rem;
      color:#6B7280;
    }

    /* CONVERSATION */
    .chat-conversation{
      flex:1;
      overflow-y:auto;
      padding-right:4px;
      display:flex;
      flex-direction:column;
      gap:6px;
    }
    .chat-day-separator{
      margin:8px auto 4px;
      font-size:.72rem;
      color:#9CA3AF;
      padding:2px 10px;
      border-radius:999px;
      background:rgba(226,232,240,.7);
    }
    .msg-row{
      display:flex;
      margin-bottom:4px;
    }
    .msg-row.me{
      justify-content:flex-end;
    }
    .msg-bubble{
      max-width:72%;
      border-radius:16px;
      padding:7px 10px 5px;
      font-size:.82rem;
      line-height:1.35;
      box-shadow:0 6px 14px rgba(15,23,42,.08);
      position:relative;
      word-wrap:break-word;
    }
    .msg-bubble.them{
      background:#EEF2FF;
      color:#111827;
      border-bottom-left-radius:4px;
    }
    .msg-bubble.me{
      background:var(--brand);
      color:#F9FAFB;
      border-bottom-right-radius:4px;
    }
    .msg-meta{
      margin-top:2px;
      display:flex;
      justify-content:flex-end;
      gap:6px;
      font-size:.68rem;
      opacity:.85;
    }
    .msg-meta span{
      white-space:nowrap;
    }

    .chat-main-input{
      padding:10px 14px;
      border-top:1px solid #E5E7EB;
      background:rgba(249,250,251,.94);
      backdrop-filter:blur(10px);
    }
    .chat-input-inner{
      border-radius:999px;
      background:rgba(255,255,255,.96);
      border:1px solid #E5E7EB;
      display:flex;
      align-items:center;
      padding:6px 10px;
      gap:8px;
      backdrop-filter:blur(10px);
    }
    .chat-input-inner textarea{
      border:none;
      outline:none;
      resize:none;
      width:100%;
      max-height:72px;
      min-height:32px;
      font:inherit;
      font-size:.85rem;
      background:transparent;
    }
    .chat-input-inner button{
      border-radius:999px;
      border:none;
      padding:6px 12px;
      font-size:.8rem;
      font-weight:600;
      background:var(--brand);
      color:#fff;
      display:inline-flex;
      align-items:center;
      gap:6px;
      cursor:pointer;
      box-shadow:0 10px 22px rgba(107,67,186,.45);
      transition:opacity .15s ease, box-shadow .15s ease, transform .15s ease;
    }
    .chat-input-inner button[disabled]{
      opacity:.55;
      cursor:not-allowed;
      box-shadow:none;
      transform:none;
    }
    .chat-input-inner button i{
      font-size:.9rem;
    }

    /* FOOTER – layout sama, warna nggak hitam */
footer{
  margin-top:10px;
  padding:24px 0 18px;
  background:linear-gradient(180deg,#EEF2FF 0%,#FFFFFF 45%,#F9FAFB 100%);
  color:#0F172A;
  border-top:1px solid #E5E7EB;
}

.footer-grid{
  display:grid;
  grid-template-columns:minmax(0,2.2fr) repeat(3,minmax(0,1.4fr));
  gap:22px;
  align-items:flex-start;
}

.f-title{
  font-weight:600;
  font-size:.9rem;
  margin-bottom:8px;
  color:#111827;
}

.f-list{
  list-style:none;
  padding:0;
  margin:0;
  font-size:.8rem;
  color:#6B7280;
}
.f-list li{
  margin-bottom:4px;
}
.f-list a{
  color:#111827;
  text-decoration:none;
  opacity:.9;
}
.f-list a:hover{
  opacity:1;
  text-decoration:underline;
}

.soc{
  margin-top:8px;
  display:flex;
  gap:10px;
}
.soc a{
  width:28px;
  height:28px;
  border-radius:999px;
  border:1px solid #CBD5F5;
  display:flex;
  align-items:center;
  justify-content:center;
  text-decoration:none;
  color:#4B5563;
  font-size:.9rem;
  background:#FFFFFF;
}
.soc a:hover{
  background:#EEF2FF;
}

.copyright{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:10px;
  font-size:.78rem;
  color:#6B7280;
  border-top:1px solid #E5E7EB;
  padding-top:8px;
  flex-wrap:wrap;
}

/* responsif footer */
@media(max-width:720px){
  .footer-grid{
    grid-template-columns:1fr 1fr;
    row-gap:18px;
  }
  .copyright{
    flex-direction:column;
    align-items:flex-start;
  }
}
@media(max-width:480px){
  .footer-grid{
    grid-template-columns:1fr;
  }
}
  </style>
</head>
<body>
@php
  $userId       = auth()->id();
  $user         = auth()->user();
  $initial      = $user ? mb_strtoupper(mb_substr($user->name ?? $user->email, 0, 1)) : 'U';
  $threads      = $threads ?? collect();
  $activeThread = $activeThread ?? null;
  $messages     = $messages ?? collect();
@endphp

<header class="nav">
  <div class="container nav-wrap">
    <a href="{{ route('catalog.user') }}" class="brand">
      <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify">
      <div>
        <div class="brand-title">Campify</div>
        <div class="brand-sub">Where Campus Meets Creativity</div>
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
        <a href="{{ route('shop.index') }}">Produk</a>
        <a href="{{ route('company') }}#tentang">Tentang Kami</a>
      </nav>

      <div class="nav-icons">
        @auth
          <a class="icon-btn" href="{{ route('notifications.index') }}">
            <i class="bi bi-bell"></i>
          </a>
        @endauth

        <a class="icon-btn" href="{{ route('cart.index') }}">
          <i class="bi bi-cart2"></i>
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
  <section class="chat-page">
    <div class="container">
      <div class="chat-shell">
        <div class="chat-layout">
          {{-- SIDEBAR LIST CHAT --}}
          <aside class="chat-sidebar">
            <div class="chat-sidebar-header">
              <div class="chat-sidebar-title">Chats</div>
              <div class="chat-sidebar-actions">
                <button type="button" class="chat-icon-btn" id="btn-new-chat" title="Mulai chat dari halaman produk/pesanan">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button type="button" class="chat-icon-btn" title="Filter / urutkan" disabled style="opacity:.55;cursor:not-allowed">
                  <i class="bi bi-list"></i>
                </button>
              </div>
            </div>

            <div class="chat-search">
              <div class="chat-search-inner">
                <i class="bi bi-search"></i>
                <input id="chat-search" type="search" placeholder="Cari nama toko" />
              </div>
            </div>

            @if($threads->isEmpty())
              <div class="chat-empty">
                Belum ada chat dengan penjual. Mulai dari halaman produk atau pesanan.
              </div>
            @else
              <div class="chat-list" id="chat-list">
                @foreach($threads as $thread)
                  @php
                    $storeName   = $thread->store_name ?? ($thread->store->name ?? 'Toko Kampus');
                    $lastMessage = $thread->last_message ?? 'Mulai percakapan dengan penjual.';
                    $timeLabel   = $thread->updated_at ? $thread->updated_at->diffForHumans() : 'Baru saja';

                    // PENTING: unread dari DB = unread_for_buyer (atau accessor unread_count di model)
                    $unread      = (int) ($thread->unread_count ?? $thread->unread_for_buyer ?? 0);

                    $isActive    = $activeThread && (int) $activeThread->id === (int) $thread->id;
                  @endphp

                  <a
                    href="{{ route('chat.index.buyer', ['thread' => $thread->id]) }}"
                    class="chat-thread {{ $isActive ? 'is-active' : '' }}"
                    data-store="{{ mb_strtolower($storeName) }}"
                  >
                    <div class="chat-thread-link">
                      <div class="chat-avatar">
                        {{ mb_strtoupper(mb_substr($storeName,0,1)) }}
                      </div>
                      <div class="chat-main-text">
                        <div class="chat-main-line">
                          <div class="chat-store-name">{{ $storeName }}</div>
                          <div class="chat-time">
                            {{ $timeLabel }}
                            @if($unread > 0)
                              <span class="chat-unread">{{ $unread }}</span>
                            @endif
                          </div>
                        </div>
                        <div class="chat-last">
                          {{ $lastMessage }}
                        </div>
                      </div>
                    </div>
                  </a>
                @endforeach
              </div>
            @endif
          </aside>

          {{-- MAIN CHAT AREA --}}
          <section class="chat-main">
            @if($activeThread)
              @php
                $storeName = $activeThread->store_name ?? ($activeThread->store->name ?? 'Toko Kampus');
                $subtitle  = !empty($activeThread->order_code)
                  ? 'Terkait pesanan #' . $activeThread->order_code
                  : 'Chat dengan penjual';
              @endphp

              <header class="chat-main-header">
                <div class="chat-main-left">
                  <div class="chat-main-avatar">
                    {{ mb_strtoupper(mb_substr($storeName,0,1)) }}
                  </div>
                  <div class="chat-main-texts">
                    <div class="chat-main-name">{{ $storeName }}</div>
                    <div class="chat-main-sub">{{ $subtitle }}</div>
                  </div>
                </div>
                <div class="chat-main-right">
                  <i class="bi bi-shield-check"></i>
                  <span>Komunikasi kamu tercatat aman.</span>
                </div>
              </header>

              <div class="chat-main-body chat-main-body--conversation">
                <div class="chat-conversation" id="chat-conversation">
                  @php $lastDateLabel = null; @endphp

                  @forelse($messages as $message)
                    @php
                      $created   = $message->created_at ?? null;
                      $dateLabel = $created ? $created->format('d M Y') : null;
                      $timeLabel = $created ? $created->format('H:i') : '';

                      // Lebih akurat: sender_id == userId
                      $isMine = $userId && isset($message->sender_id)
                        ? ((int) $message->sender_id === (int) $userId)
                        : ((bool) ($message->is_from_buyer ?? false));
                    @endphp

                    @if($dateLabel && $dateLabel !== $lastDateLabel)
                      <div class="chat-day-separator">{{ $dateLabel }}</div>
                      @php $lastDateLabel = $dateLabel; @endphp
                    @endif

                    <div class="msg-row {{ $isMine ? 'me' : 'them' }}">
                      <div class="msg-bubble {{ $isMine ? 'me' : 'them' }}">
                        <div>{{ $message->body ?? '' }}</div>
                        <div class="msg-meta">
                          <span>{{ $timeLabel }}</span>
                        </div>
                      </div>
                    </div>
                  @empty
                    <div class="chat-empty-state">
                      <div class="chat-empty-title">Mulai Percakapan</div>
                      <p class="chat-empty-text">
                        Kirim pesan pertama ke penjual untuk koordinasi pengiriman, tanya stok,
                        atau konfirmasi detail pesanan.
                      </p>
                    </div>
                  @endforelse
                </div>
              </div>

              <div class="chat-main-input">
                <form
                  class="chat-input-inner"
                  method="POST"
                  action="{{ route('chat.send.buyer', ['thread' => $activeThread->id]) }}"
                >
                  @csrf
                  <textarea
                    rows="1"
                    name="message"
                    placeholder="Ketik pesan ke {{ $storeName }}..."
                    required
                  ></textarea>
                  <button type="submit" id="btn-send">
                    <i class="bi bi-send-fill"></i>
                    <span>Kirim</span>
                  </button>
                </form>
              </div>
            @else
              {{-- BELUM PILIH CHAT --}}
              <header class="chat-main-header">
                <div class="chat-main-left">
                  <div class="chat-main-avatar">
                    <i class="bi bi-chat-dots"></i>
                  </div>
                  <div class="chat-main-texts">
                    <div class="chat-main-name">Campify Chat</div>
                    <div class="chat-main-sub">
                      Kirim pesan ke penjual langsung dari Campify.
                    </div>
                  </div>
                </div>
                <div class="chat-main-right">
                  <i class="bi bi-shield-check"></i>
                  <span>Pesan kamu tersimpan aman.</span>
                </div>
              </header>

              <div class="chat-main-body chat-main-body--empty">
                <div class="chat-empty-state">
                  <div class="chat-empty-title">Campify Chat</div>
                  <p class="chat-empty-text">
                    Pilih salah satu chat di sebelah kiri, atau mulai chat baru dari halaman
                    produk/pesanan. Kamu bisa koordinasi pengiriman, tanya stok, dan follow-up transaksi.
                  </p>
                </div>
              </div>

              <div class="chat-main-input">
                <div class="chat-input-inner">
                  <textarea rows="1" placeholder="Pilih chat dulu sebelum mengirim pesan..." disabled></textarea>
                  <button type="button" disabled>
                    <i class="bi bi-send-fill"></i>
                    <span>Kirim</span>
                  </button>
                </div>
              </div>
            @endif
          </section>
        </div>
      </div>
    </div>
  </section>
</main>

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

    // auto scroll ke bawah kalau ada percakapan
    const convo = document.getElementById('chat-conversation');
    if (convo) {
      convo.scrollTop = convo.scrollHeight;
    }

    // enable/disable tombol kirim + enter untuk kirim
    const textarea = document.querySelector('.chat-input-inner textarea[name="message"]');
    const btnSend  = document.getElementById('btn-send');
    if (textarea && btnSend) {
      const toggleState = () => {
        const hasText = textarea.value.trim().length > 0;
        btnSend.disabled = !hasText;
      };
      toggleState();
      textarea.addEventListener('input', toggleState);

      textarea.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
          e.preventDefault();
          if (!btnSend.disabled) {
            btnSend.closest('form').submit();
          }
        }
      });
    }

    // sidebar search (client-side)
    const search = document.getElementById('chat-search');
    const list   = document.getElementById('chat-list');
    if (search && list) {
      search.addEventListener('input', function () {
        const q = (search.value || '').trim().toLowerCase();
        const items = list.querySelectorAll('.chat-thread');
        items.forEach(it => {
          const key = it.getAttribute('data-store') || '';
          it.style.display = (!q || key.includes(q)) ? '' : 'none';
        });
      });
    }

    // tombol "chat baru" -> arahkan user ke produk/pesanan (tanpa ubah UI)
    const btnNewChat = document.getElementById('btn-new-chat');
    if (btnNewChat) {
      btnNewChat.addEventListener('click', function () {
        // Arahkan ke halaman produk sebagai entry point untuk start chat
        window.location.href = "{{ route('shop.index') }}";
      });
    }
  });
</script>
</body>
</html>
