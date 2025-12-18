{{-- resources/views/profile/security.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Keamanan & Login</title>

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

    /* NAVBAR (sama kayak profile) */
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
      width:36px;height:36px;
      border-radius:50%;
      display:grid;place-items:center;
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
    .btn-login:hover{
      filter:brightness(1.05);
      box-shadow:0 16px 38px rgba(107,67,186,.6);
      transform:translateY(-1px);
    }

    /* PROFILE DROPDOWN (sama kayak profile) */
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

    /* HERO SECURITY */
    .profile-hero{
      padding:22px 0 10px;
    }
    .profile-hero-inner{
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
      align-items:center;
      gap:16px;
      flex-wrap:wrap;
    }
    .sec-hero-left{
      display:flex;
      flex-direction:column;
      gap:4px;
      min-width:0;
    }
    .sec-title{
      font-size:1.3rem;
      font-weight:800;
      color:#111827;
    }
    .sec-sub{
      font-size:.86rem;
      color:#4B5563;
      max-width:520px;
    }
    .sec-pill{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:7px 11px;
      border-radius:999px;
      font-size:.78rem;
      font-weight:600;
      background:#F3F4FF;
      color:#4338CA;
      border:1px solid #E5E7FB;
      margin-top:6px;
    }
    .sec-pill i{font-size:.95rem;}
    .sec-hero-right{
      display:flex;
      flex-direction:column;
      gap:6px;
      align-items:flex-end;
    }
    .sec-hero-right small{
      font-size:.78rem;
      color:#6B7280;
    }
    .btn-outline-small{
      padding:7px 12px;
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#FFFFFF;
      font-size:.8rem;
      font-weight:600;
      display:inline-flex;
      align-items:center;
      gap:6px;
      cursor:pointer;
      text-decoration:none;
      color:#374151;
    }
    .btn-outline-small i{font-size:.9rem;}

    @media (max-width:880px){
      .profile-hero-inner{
        flex-direction:column;
        align-items:flex-start;
      }
      .sec-hero-right{
        align-items:flex-start;
      }
    }

    /* MAIN LAYOUT */
    .profile-main{
      padding:18px 0 32px;
    }
    .settings-shell{
      border-radius:26px;
      background:linear-gradient(145deg,#F9FAFF 0%,#FFFFFF 45%,#EEF2FF 100%);
      box-shadow:0 20px 48px rgba(15,23,42,.08);
      padding:14px 16px 18px;
    }
    .settings-layout{
      display:grid;
      grid-template-columns:240px minmax(0,1fr);
      gap:18px;
      align-items:flex-start;
    }
    @media (max-width:880px){
      .settings-layout{
        grid-template-columns:1fr;
      }
    }

    /* SIDEBAR (sama konsep dengan profile) */
    .settings-sidebar{
      background:#FFFFFF;
      border-radius:20px;
      border:1px solid #E5E7EB;
      box-shadow:0 16px 34px rgba(15,23,42,.06);
      padding:12px 12px 14px;
    }
    .settings-sidebar-header{
      display:flex;
      align-items:center;
      justify-content:space-between;
      margin-bottom:10px;
    }
    .settings-sidebar-title{
      font-size:.9rem;
      font-weight:700;
      color:#111827;
      display:flex;
      align-items:center;
      gap:8px;
    }
    .settings-sidebar-title i{
      font-size:1rem;
      color:#4C1D95;
    }
    .settings-sidebar-tag{
      font-size:.72rem;
      padding:3px 7px;
      border-radius:999px;
      background:#EEF2FF;
      color:#4C1D95;
      border:1px solid rgba(129,140,248,.4);
    }
    .settings-nav{
      margin-top:4px;
      padding-top:4px;
      border-top:1px solid #E5E7EB;
      display:flex;
      flex-direction:column;
      gap:4px;
    }
    .settings-nav-group-label{
      font-size:.76rem;
      font-weight:600;
      color:#9CA3AF;
      margin:6px 4px 2px;
      text-transform:uppercase;
      letter-spacing:.04em;
    }
    .settings-nav-item{
      border-radius:12px;
      padding:7px 9px;
      display:flex;
      align-items:center;
      gap:8px;
      font-size:.82rem;
      color:#4B5563;
      cursor:pointer;
      transition:background .15s ease, color .15s ease, box-shadow .15s ease, transform .15s ease;
      text-decoration:none;
    }
    .settings-nav-item i{
      font-size:.95rem;
      color:#9CA3AF;
      flex-shrink:0;
    }
    .settings-nav-labels{
      display:flex;
      flex-direction:column;
      gap:2px;
      min-width:0;
    }
    .settings-nav-label-main{
      font-weight:600;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }
    .settings-nav-label-sub{
      font-size:.72rem;
      color:#9CA3AF;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }
    .settings-nav-item.is-active{
      background:linear-gradient(135deg,#EEF2FF,#F5ECFF);
      color:#312E81;
      box-shadow:0 10px 22px rgba(79,70,229,.22);
      transform:translateY(-1px);
    }
    .settings-nav-item.is-active i{
      color:#4C1D95;
    }
    .settings-nav-item:hover:not(.is-active){
      background:#F9FAFB;
      transform:translateY(-1px);
      box-shadow:0 8px 18px rgba(15,23,42,.04);
    }

    .settings-sidebar-note{
      margin-top:10px;
      padding:8px 9px;
      border-radius:12px;
      background:#F9FAFB;
      border:1px dashed #E5E7EB;
      font-size:.75rem;
      color:#6B7280;
      display:flex;
      align-items:flex-start;
      gap:6px;
    }
    .settings-sidebar-note i{
      font-size:.9rem;
      color:#4C1D95;
      margin-top:2px;
    }

    /* PANELS */
    .settings-content{
      display:flex;
      flex-direction:column;
      gap:12px;
    }
    .settings-panel{
      background:#FFFFFF;
      border-radius:20px;
      border:1px solid #E5E7EB;
      box-shadow:0 16px 40px rgba(15,23,42,.07);
      padding:14px 16px 16px;
    }
    .settings-panel-header{
      margin-bottom:8px;
      display:flex;
      justify-content:space-between;
      align-items:flex-end;
      gap:8px;
    }
    .settings-panel-title{
      font-size:1rem;
      font-weight:800;
      color:#111827;
    }
    .settings-panel-sub{
      font-size:.82rem;
      color:#6B7280;
    }
    .settings-panel-badge{
      font-size:.78rem;
      padding:4px 9px;
      border-radius:999px;
      background:#F3F4FF;
      color:#4338CA;
      border:1px solid #E5E7FB;
      display:inline-flex;
      align-items:center;
      gap:6px;
    }
    .settings-panel-badge i{font-size:.9rem;}

    .form-grid{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:10px 16px;
      margin-top:8px;
    }
    @media (max-width:720px){
      .form-grid{grid-template-columns:1fr;}
    }
    .form-group{
      display:flex;
      flex-direction:column;
      gap:4px;
      font-size:.86rem;
    }
    .form-group-full{grid-column:1 / -1;}
    .form-label{
      font-weight:600;
      color:#374151;
      display:flex;
      align-items:center;
      gap:6px;
    }
    .form-label span.tag{
      font-size:.72rem;
      font-weight:500;
      padding:2px 6px;
      border-radius:999px;
      background:#EEF2FF;
      color:#4C1D95;
    }
    .form-input{
      border-radius:10px;
      border:1px solid #E5E7EB;
      padding:8px 10px;
      font:inherit;
      outline:none;
      transition:border-color .15s ease, box-shadow .15s ease;
    }
    .form-input:focus{
      border-color:var(--brand);
      box-shadow:0 0 0 1px rgba(129,140,248,.45);
    }
    .form-help{
      font-size:.75rem;
      color:#9CA3AF;
    }
    .form-error{
      font-size:.75rem;
      color:#DC2626;
      margin-top:2px;
    }

    .settings-panel-footer{
      margin-top:12px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:10px;
      flex-wrap:wrap;
    }
    .profile-status{
      font-size:.78rem;
      color:#6B7280;
      display:flex;
      align-items:center;
      gap:6px;
    }
    .status-dot{
      width:8px;height:8px;border-radius:999px;
      background:radial-gradient(circle at 30% 30%,#22C55E,#15803D);
      box-shadow:0 0 0 4px rgba(34,197,94,.4);
    }
    .btn-primary{
      border:none;
      border-radius:999px;
      padding:8px 16px;
      font-size:.84rem;
      font-weight:600;
      background:var(--brand);
      color:#fff;
      display:inline-flex;
      align-items:center;
      gap:6px;
      cursor:pointer;
      box-shadow:0 12px 28px rgba(107,67,186,.5);
    }
    .btn-primary i{font-size:.9rem;}

    .pill-coming{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:4px 8px;
      border-radius:999px;
      font-size:.75rem;
      background:#FEF3C7;
      color:#92400E;
      border:1px solid #FBBF24;
    }

    /* FOOTER */
    footer{margin:28px 0 16px;}
    .footer-grid{
      display:grid;
      grid-template-columns:2fr 1.6fr 1.6fr 1.2fr;
      gap:18px;
    }
    .f-title{font-weight:700;margin-bottom:6px;}
    .f-list{list-style:none;padding:0;margin:0;}
    .f-list li{margin:6px 0;font-size:.92rem;color:#4f5663;}
    .f-list a{text-decoration:none;color:inherit;}
    .soc{display:flex;gap:10px;margin-top:8px;}
    .soc a{
      width:34px;height:34px;
      display:grid;place-items:center;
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
  /** @var \App\Models\User $user */
  $user   = $user ?? auth()->user();
  $store  = $user?->store;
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
                <a href="{{ route('store.create') }}" class="profile-item">
                  <i class="bi bi-shop"></i>
                  <span>Buka Toko</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                  @csrf
                  <button type="submit" class="profile-item profile-item-danger">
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
    {{-- HERO SECURITY --}}
    <section class="profile-hero">
      <div class="container">
        <div class="profile-hero-inner">
          <div class="sec-hero-left">
            <div class="sec-title">Keamanan & Login</div>
            <div class="sec-sub">
              Atur password, pantau perangkat yang dipakai login, dan pastikan akses ke akun Kamu tetap aman.
            </div>
            <div class="sec-pill">
              <i class="bi bi-shield-check"></i>
              <span>Tips: ganti password berkala & jangan bagikan ke siapa pun.</span>
            </div>
          </div>
          <div class="sec-hero-right">
            <a href="{{ route('profile.edit') }}" class="btn-outline-small">
              <i class="bi bi-arrow-left"></i>
              <span>Kembali ke profil</span>
            </a>
            <small>Terakhir diperbarui: {{ $user->updated_at?->diffForHumans() }}</small>
          </div>
        </div>
      </div>
    </section>

    {{-- MAIN CONTENT --}}
    <section class="profile-main">
      <div class="container">
        <div class="settings-shell">
          <div class="settings-layout">
            {{-- SIDEBAR --}}
            <aside class="settings-sidebar">
              <div class="settings-sidebar-header">
                <div class="settings-sidebar-title">
                  <i class="bi bi-sliders"></i>
                  <span>Pengaturan akun</span>
                </div>
                <span class="settings-sidebar-tag">Keamanan</span>
              </div>

              <div class="settings-nav">
                <div class="settings-nav-group-label">Akun</div>

                <a href="{{ route('profile.edit') }}" class="settings-nav-item">
                  <i class="bi bi-person-badge"></i>
                  <div class="settings-nav-labels">
                    <span class="settings-nav-label-main">Ringkasan profil</span>
                    <span class="settings-nav-label-sub">Data utama & visibilitas publik</span>
                  </div>
                </a>

                <a href="{{ route('orders.index.buyer') }}" class="settings-nav-item">
                  <i class="bi bi-bag-check"></i>
                  <div class="settings-nav-labels">
                    <span class="settings-nav-label-main">Pesanan saya</span>
                    <span class="settings-nav-label-sub">Riwayat & status pesanan</span>
                  </div>
                </a>

                <a href="{{ $store ? route('seller.dashboard') : route('store.create') }}" class="settings-nav-item">
                  <i class="bi bi-shop"></i>
                  <div class="settings-nav-labels">
                    <span class="settings-nav-label-main">Toko saya</span>
                    @if($store)
                      <span class="settings-nav-label-sub">{{ $store->name }}</span>
                    @else
                      <span class="settings-nav-label-sub">Belum punya toko, yuk mulai</span>
                    @endif
                  </div>
                </a>

                <div class="settings-nav-group-label">Preferensi</div>

                <a href="{{ route('notifications.index') }}" class="settings-nav-item">
                  <i class="bi bi-bell"></i>
                  <div class="settings-nav-labels">
                    <span class="settings-nav-label-main">Notifikasi</span>
                    <span class="settings-nav-label-sub">Email & info penting</span>
                  </div>
                </a>

                <a href="{{ route('security.index') }}" class="settings-nav-item is-active">
                  <i class="bi bi-shield-lock"></i>
                  <div class="settings-nav-labels">
                    <span class="settings-nav-label-main">Keamanan & login</span>
                    <span class="settings-nav-label-sub">Password & perangkat login</span>
                  </div>
                </a>
              </div>

              <div class="settings-sidebar-note">
                <i class="bi bi-lightbulb"></i>
                <span>
                  Jangan gunakan password yang sama dengan akun lain. Aktifkan lapisan keamanan tambahan
                  kalau nanti fitur verifikasi dua langkah sudah tersedia.
                </span>
              </div>
            </aside>

            {{-- CONTENT --}}
            <section class="settings-content">
              {{-- PANEL 1: INFO LOGIN --}}
              <div class="settings-panel">
                <div class="settings-panel-header">
                  <div>
                    <div class="settings-panel-title">Informasi login utama</div>
                    <div class="settings-panel-sub">
                      Email dan role utamamu di Campify. Email ini dipakai untuk login dan pemulihan akun.
                    </div>
                  </div>
                  <div class="settings-panel-badge">
                    <i class="bi bi-person-gear"></i>
                    <span>Account Identity</span>
                  </div>
                </div>

                <div class="form-grid">
                  <div class="form-group">
                    <div class="form-label">
                      <span>Alamat email</span>
                    </div>
                    <input type="email" class="form-input" value="{{ $user->email }}" readonly>
                    <div class="form-help">
                      Tidak bisa diubah dari sini. Kalau butuh ganti email login, hubungi support Campify.
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="form-label">
                      <span>Peran akun</span>
                    </div>
                    <input type="text" class="form-input" value="{{ ucfirst($user->role ?? 'buyer') }}" readonly>
                    <div class="form-help">
                      Role menentukan fitur yang bisa kamu akses (buyer / seller / admin).
                    </div>
                  </div>
                </div>
              </div>

              {{-- PANEL 2: GANTI PASSWORD --}}
              <div class="settings-panel">
                <div class="settings-panel-header">
                  <div>
                    <div class="settings-panel-title">Ganti password</div>
                    <div class="settings-panel-sub">
                      Pakai password yang kuat: minimal 8 karakter, kombinasikan huruf besar, kecil, angka, dan simbol.
                    </div>
                  </div>
                  <div class="settings-panel-badge">
                    <i class="bi bi-key"></i>
                    <span>Password</span>
                  </div>
                </div>

                @if (session('status') === 'password-updated')
                  <div class="profile-status" style="margin-bottom:8px;">
                    <span class="status-dot"></span>
                    <span>Password berhasil diperbarui.</span>
                  </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                  @csrf
                  @method('PUT')

                  <div class="form-grid">
                    <div class="form-group form-group-full">
                      <label class="form-label" for="current_password">
                        <span>Password saat ini</span>
                      </label>
                      <input id="current_password" name="current_password" type="password"
                             class="form-input" autocomplete="current-password">
                      <div class="form-help">
                        Untuk alasan keamanan, kamu harus memasukkan password lama sebelum mengubah ke yang baru.
                      </div>
                      @error('current_password')
                        <div class="form-error">{{ $message }}</div>
                      @enderror
                    </div>

                    <div class="form-group">
                      <label class="form-label" for="password">
                        <span>Password baru</span>
                      </label>
                      <input id="password" name="password" type="password"
                             class="form-input" autocomplete="new-password">
                      @error('password')
                        <div class="form-error">{{ $message }}</div>
                      @enderror
                    </div>

                    <div class="form-group">
                      <label class="form-label" for="password_confirmation">
                        <span>Konfirmasi password baru</span>
                      </label>
                      <input id="password_confirmation" name="password_confirmation" type="password"
                             class="form-input" autocomplete="new-password">
                    </div>
                  </div>

                  <div class="settings-panel-footer">
                    <div class="profile-status">
                      <span class="status-dot"></span>
                      <span>Perubahan password akan langsung berlaku di semua sesi login berikutnya.</span>
                    </div>
                    <button type="submit" class="btn-primary">
                      <i class="bi bi-save"></i>
                      <span>Simpan password baru</span>
                    </button>
                  </div>
                </form>
              </div>

              {{-- PANEL 3: PERANGKAT & 2FA (placeholder, tampilan saja) --}}
              <div class="settings-panel">
                <div class="settings-panel-header">
                  <div>
                    <div class="settings-panel-title">Perangkat & verifikasi tambahan</div>
                    <div class="settings-panel-sub">
                      Lihat ringkasan perangkat yang pernah dipakai login dan rencana verifikasi dua langkah.
                    </div>
                  </div>
                  <div class="settings-panel-badge">
                    <i class="bi bi-shield-lock"></i>
                    <span>Advanced Security</span>
                  </div>
                </div>

                <div class="form-group form-group-full">
                  <div class="form-label">
                    <span>Perangkat terakhir</span>
                  </div>
                  <div class="form-help">
                    Fitur detail perangkat dan logout dari semua sesi akan ditambahkan di tahap berikutnya.
                    Untuk sekarang, kalau kamu merasa akun dicurigai, langsung ganti password dan logout dari
                    semua browser yang kamu pakai.
                  </div>
                </div>

                <div class="form-group form-group-full" style="margin-top:8px;">
                  <div class="form-label">
                    <span>Verifikasi dua langkah (2FA)</span>
                    <span class="pill-coming">
                      <i class="bi bi-clock-history"></i>
                      <span>Segera hadir</span>
                    </span>
                  </div>
                  <div class="form-help">
                    Nantinya kamu bisa menambahkan lapisan keamanan ekstra dengan kode OTP saat login.
                  </div>
                </div>
              </div>
            </section>
          </div>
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
    });
  </script>
</body>
</html>
