{{-- resources/views/checkout/payment.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Pembayaran</title>

  {{-- Font & Icons --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    :root{
      --brand:#6B43BA;
      --brand-2:#521276;
      --text:#0F172A;
      --muted:#6B7280;
      --line:#DDE7F4;
      --bg1:#EAF2FF;
      --bg2:#F7FBFF;
      --danger:#EF4444;
      --success:#16A34A;
    }

    *{box-sizing:border-box;margin:0;padding:0}
    html,body{min-height:100%}
    body{
      font-family:'Poppins',system-ui,-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
      background:linear-gradient(180deg,#ECFEFF 0%,#F4F4FF 40%,#FFFFFF 100%);
      color:var(--text);
      min-height:100vh;
    }

    .page-wrap{
      min-height:100vh;
      display:flex;
      flex-direction:column;
    }

    .container{
      max-width:1160px;
      margin:0 auto;
      padding:0 18px;
    }

    /* ========== HEADER GLOBAL ========== */
    .site-header{
      position:sticky;
      top:0;
      z-index:40;
      background:#FFFFFF;
      border-bottom:1px solid #E5E7EB;
    }
    .header-inner{
      height:72px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:24px;
    }
    .header-brand{
      display:flex;
      align-items:center;
      gap:10px;
      text-decoration:none;
    }
    .header-logo{
      height:46px;
      width:auto;
      display:block;
    }
    .header-brand-title{
      font-weight:800;
      font-size:1.25rem;
      color:var(--brand-2);
      line-height:1.1;
    }
    .header-brand-sub{
      font-size:.8rem;
      font-weight:600;
      color:var(--brand-2);
    }

    .header-actions{
      display:flex;
      align-items:center;
      gap:12px;
    }
    .header-icon-btn{
      width:40px;
      height:40px;
      border-radius:999px;
      border:1.5px solid #E5E7EB;
      background:#FFFFFF;
      display:grid;
      place-items:center;
      box-shadow:0 10px 22px rgba(148,163,184,.28);
      color:#111827;
      cursor:pointer;
      position:relative;
      text-decoration:none;
    }
    .header-icon-btn i{
      font-size:1.1rem;
    }
    .icon-badge{
      position:absolute;
      top:-4px;
      right:-4px;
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

    .header-login-link{
      font-size:.86rem;
      font-weight:600;
      color:var(--brand-2);
      padding:8px 16px;
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#FFFFFF;
      box-shadow:0 8px 20px rgba(148,163,184,.2);
      display:inline-flex;
      align-items:center;
      gap:6px;
      text-decoration:none;
    }
    .header-login-link i{font-size:1rem;}

    /* PROFILE DROPDOWN */
    .profile-menu{position:relative;}
    .profile-toggle{cursor:pointer;background:transparent;border:none;padding:0;}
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

    /* MODAL BASE (logout & success) */
    .backdrop-base{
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
    .backdrop-base.is-open{
      opacity:1;
      pointer-events:auto;
    }
    .dialog-base{
      width:100%;
      max-width:340px;
      background:#ffffff;
      border-radius:22px;
      padding:18px 18px 14px;
      box-shadow:0 24px 50px rgba(15,23,42,.35);
      text-align:left;
    }
    .dialog-base h3{
      margin:0 0 6px;
      font-size:1rem;
      font-weight:700;
      color:#111827;
    }
    .dialog-base p{
      margin:0 0 14px;
      font-size:.85rem;
      color:#6B7280;
    }
    .dialog-actions{
      display:flex;
      justify-content:flex-end;
      gap:8px;
    }
    .btn-outline{
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
      padding:6px 14px;
      font-size:.8rem;
      font-weight:500;
      color:#4B5563;
      cursor:pointer;
    }
    .btn-danger{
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
    .btn-primary-sm{
      border-radius:999px;
      border:none;
      padding:6px 14px;
      font-size:.8rem;
      font-weight:600;
      cursor:pointer;
      background:var(--brand);
      color:#ffffff;
      box-shadow:0 12px 26px rgba(107,67,186,.55);
    }

    /* modal success khusus */
    .dialog-success{
      border:1px solid #BBF7D0;
      background:linear-gradient(135deg,#ECFDF3,#FFFFFF);
    }
    .dialog-success-header{
      display:flex;
      align-items:flex-start;
      gap:10px;
      margin-bottom:10px;
    }
    .dialog-success-icon{
      width:32px;
      height:32px;
      border-radius:999px;
      background:#DCFCE7;
      border:1px solid #BBF7D0;
      display:flex;
      align-items:center;
      justify-content:center;
      color:var(--success);
      font-size:18px;
    }
    .dialog-success h3{
      margin:0 0 4px;
    }
    .dialog-success p{
      margin:0;
    }
    .dialog-success .dialog-actions{
      margin-top:14px;
    }

    /* ========== HERO FLOW PEMBAYARAN (mirip Checkout) ========== */
    .flow-hero{
      padding:22px 0 8px;
    }
    .flow-hero-inner{
      border-radius:26px;
      padding:20px 24px 18px;
      background:
        radial-gradient(circle at 0% 0%,rgba(180,213,255,.6) 0%,transparent 55%),
        radial-gradient(circle at 100% 0%,rgba(226,232,255,.6) 0%,transparent 55%),
        linear-gradient(135deg,#ECFEFF 0%,#F7FBFF 40%,#FFFFFF 100%);
      border:1px solid rgba(209,213,219,.9);
      box-shadow:0 18px 40px rgba(148,163,184,.35);
    }
    .flow-breadcrumb{
      font-size:.8rem;
      color:#9CA3AF;
      margin-bottom:4px;
    }
    .flow-breadcrumb a{
      color:#9CA3AF;
      text-decoration:none;
    }
    .flow-breadcrumb a:hover{
      color:#6B7280;
    }
    .flow-breadcrumb .current{
      color:#6B7280;
      font-weight:500;
    }
    .flow-title{
      font-size:1.5rem;
      font-weight:700;
      color:#111827;
      margin-bottom:4px;
    }
    .flow-sub{
      font-size:.9rem;
      color:#4B5563;
      max-width:640px;
    }

    .flow-steps{
      margin-top:18px;
      display:flex;
      align-items:center;
      gap:10px;
    }
    .flow-step-pill{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:6px 16px;
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#FFFFFF;
      font-size:.85rem;
      font-weight:500;
      white-space:nowrap;
    }
    .flow-step-index{
      width:22px;
      height:22px;
      border-radius:999px;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:.78rem;
      font-weight:600;
    }
    .flow-step-pill.done{
      background:#DCFCE7;
      border-color:#BBF7D0;
      color:#166534;
    }
    .flow-step-pill.done .flow-step-index{
      background:#22C55E;
      color:#fff;
    }
    .flow-step-pill.current{
      background:linear-gradient(135deg,#4F46E5,#7C3AED);
      border-color:transparent;
      color:#fff;
      box-shadow:0 10px 24px rgba(79,70,229,.4);
    }
    .flow-step-pill.current .flow-step-index{
      background:rgba(255,255,255,.18);
      color:#fff;
    }
    .flow-step-pill.upcoming{
      background:#F9FAFB;
      color:#6B7280;
    }
    .flow-step-pill.upcoming .flow-step-index{
      background:#E5E7EB;
      color:#4B5563;
    }
    .flow-step-line{
      flex:1;
      height:1px;
      background:linear-gradient(90deg,rgba(148,163,184,.2),rgba(148,163,184,.55));
    }

    /* MAIN layout */
    .main{
      flex:1;
      padding:24px 0 40px;
    }
    .main-inner{
      width:100%;
      max-width:960px;
      margin:0 auto;
      display:flex;
      flex-direction:column;
      gap:20px;
    }

    /* Card pembayaran */
    .pay-card{
      background:#FFFFFF;
      border-radius:18px;
      box-shadow:0 18px 40px rgba(15,23,42,.10);
      padding:24px 24px 20px;
      display:flex;
      flex-direction:column;
      gap:18px;
    }
    .pay-header{
      display:flex;
      justify-content:space-between;
      gap:12px;
      align-items:flex-start;
    }
    .pay-title{
      font-size:18px;
      font-weight:600;
      margin-bottom:4px;
    }
    .pay-subtitle{
      font-size:12px;
      color:var(--muted);
      display:flex;
      align-items:center;
      gap:6px;
      flex-wrap:wrap;
    }
    .timer-pill{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:4px 10px;
      border-radius:999px;
      background:#FEF9C3;
      color:#854D0E;
      font-size:11px;
      font-weight:500;
    }
    .pay-meta{
      display:flex;
      flex-wrap:wrap;
      gap:10px 20px;
      font-size:12px;
      margin-top:10px;
      color:var(--muted);
    }
    .pay-meta strong{color:var(--text);font-weight:600}

    .amount-box{
      margin-top:6px;
      font-size:22px;
      font-weight:700;
      color:var(--brand-2);
    }

    /* body: QR di tengah */
    .pay-body{
      display:flex;
      flex-direction:column;
      align-items:center;
      gap:14px;
      margin-top:4px;
    }

    .qr-box{
      max-width:320px;
      width:100%;
      border-radius:16px;
      border:1px solid var(--line);
      background:var(--bg2);
      padding:18px 18px 16px;
      display:flex;
      flex-direction:column;
      align-items:center;
      gap:10px;
    }
    .qr-inner{
      width:230px;
      height:230px;
      border-radius:14px;
      background:#fff;
      display:flex;
      align-items:center;
      justify-content:center;
      overflow:hidden;
      border:1px solid #E5E7EB;
    }
    .qr-inner img{
      max-width:100%;
      max-height:100%;
      display:block;
    }
    .qr-placeholder{
      font-size:14px;
      color:var(--muted);
      text-align:center;
      padding:0 10px;
    }
    .qr-label{
      font-size:11px;
      color:var(--muted);
      text-align:center;
    }
    .qr-channel{
      font-size:12px;
      font-weight:600;
      color:var(--text);
      display:flex;
      align-items:center;
      gap:6px;
    }

    .info-banner{
      max-width:430px;
      width:100%;
      display:flex;
      align-items:flex-start;
      gap:10px;
      padding:10px 12px;
      border-radius:14px;
      background:#FEF2F2;
      border:1px solid #FECACA;
      font-size:11px;
      color:#991B1B;
    }
    .info-banner i{font-size:13px;margin-top:2px;}
    .info-banner-text{
      text-align:left;
    }

    /* ========== FOOTER GLOBAL ========== */
    .site-footer{
      margin:28px 0 16px;
      padding-top:8px;
      background:linear-gradient(180deg,#F9FAFB 0,#FFFFFF 100%);
      border-top:1px solid #E5E7EB;
    }
    .footer-main{
      display:grid;
      grid-template-columns:2fr 1.6fr 1.6fr 1.2fr;
      gap:18px;
      padding-top:12px;
    }
    .footer-brand{
      display:flex;
      align-items:flex-start;
      gap:10px;
      text-decoration:none;
    }
    .footer-logo{
      height:46px;
      width:auto;
      display:block;
    }
    .footer-brand-title{
      font-weight:800;
      font-size:1.15rem;
      color:var(--brand-2);
      line-height:1.1;
    }
    .footer-brand-sub{
      font-size:.8rem;
      font-weight:600;
      color:var(--brand-2);
    }

    .f-title{
      font-weight:700;
      margin-bottom:6px;
      font-size:.95rem;
      color:#111827;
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
    .f-list a:hover{
      color:var(--brand-2);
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
      box-shadow:0 8px 18px rgba(148,163,184,.25);
    }

    .footer-bottom{
      margin-top:14px;
      padding-bottom:8px;
      display:flex;
      justify-content:space-between;
      font-size:.9rem;
      color:#556;
      align-items:center;
      gap:12px;
    }

    @media (max-width:880px){
      .footer-main{grid-template-columns:1fr 1fr;}
    }
    @media (max-width:768px){
      .header-inner{padding-inline:4px;}
      .pay-card{padding:18px 16px;}
    }
    @media (max-width:640px){
      .footer-main{grid-template-columns:1fr;}
      .footer-bottom{flex-direction:column;align-items:flex-start;}
    }
  </style>
</head>
<body>
@php
  /** @var \App\Models\User|null $user */
  $user = auth()->user();
  $cartCount = $cartCount ?? 0;

  /** @var \App\Models\Order|null $order */
  $order        = $order ?? null;
  $orderCode    = $orderCode ?? ($order ? $order->code : 'CMP-2025-0001');
  $amount       = $amount ?? ($order ? $order->total_price : 0);

  // route PATCH untuk menandai order "paid" + notif seller
  $payUrl = $order ? route('orders.pay.buyer', $order) : '';

  // setelah sukses, user dibawa ke halaman pesanan
  $ordersIndexUrl = route('orders.index.buyer');
@endphp

<div class="page-wrap">
  {{-- HEADER GLOBAL --}}
  <header class="site-header">
    <div class="container header-inner">
      <a href="{{ route('catalog.user') }}" class="header-brand">
        <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify" class="header-logo">
        <div>
          <div class="header-brand-title">Campify</div>
          <div class="header-brand-sub">Where Campus Meets Creativity</div>
        </div>
      </a>

      <div class="header-actions">
        <a class="header-icon-btn" href="{{ route('cart.index') }}">
          <i class="bi bi-cart2"></i>
          @if($cartCount > 0)
            <span class="icon-badge">{{ $cartCount }}</span>
          @endif
        </a>

        @auth
          <div class="profile-menu">
            <button type="button" class="header-icon-btn profile-toggle">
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
          <a href="{{ route('login') }}" class="header-login-link">
            <i class="bi bi-box-arrow-in-right"></i>
            <span>Login / Register</span>
          </a>
        @endauth
      </div>
    </div>
  </header>

  {{-- HERO FLOW PEMBAYARAN (di bawah navbar) --}}
  <section class="flow-hero">
    <div class="container">
      <div class="flow-hero-inner">
        <div class="flow-breadcrumb">
          <a href="{{ route('catalog.user') }}">Beranda</a>
          <span> / </span>
          <span>Keranjang</span>
          <span> / </span>
          <span class="current">Pembayaran</span>
        </div>
        <h1 class="flow-title">Pembayaran</h1>
        <p class="flow-sub">
          Scan QR dan selesaikan pembayaranmu. Setelah pembayaran berhasil,
          pesananmu akan otomatis tercatat di Campify.
        </p>

        <div class="flow-steps">
          <div class="flow-step-pill done">
            <span class="flow-step-index">
              <i class="bi bi-check-lg"></i>
            </span>
            <span>Keranjang</span>
          </div>

          <div class="flow-step-line"></div>

          <div class="flow-step-pill done">
            <span class="flow-step-index">
              <i class="bi bi-check-lg"></i>
            </span>
            <span>Checkout</span>
          </div>

          <div class="flow-step-line"></div>

          <div class="flow-step-pill current">
            <span class="flow-step-index">3</span>
            <span>Pembayaran</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- MAIN --}}
  <main class="main">
    <div class="container">
      <div class="main-inner">
        {{-- Card pembayaran --}}
        <section class="pay-card" id="pay-card">
          <div class="pay-header">
            <div>
              <div class="pay-title">Scan QR untuk menyelesaikan pembayaranmu</div>
              <div class="pay-subtitle">
                <span>Selesaikan pembayaran dalam</span>
                <span class="timer-pill">
                  <i class="bi bi-clock"></i>
                  {{-- timer visual 2 menit --}}
                  <span id="countdown">02:00</span>
                </span>
              </div>

              <div class="pay-meta">
                <div>Nomor pesanan: <strong>{{ $orderCode }}</strong></div>
                <div>Metode: <strong>QRIS</strong></div>
              </div>

              <div class="amount-box">
                Rp {{ number_format($amount ?? 0, 0, ',', '.') }}
              </div>
            </div>
          </div>

          <div class="pay-body">
            <div class="qr-box">
              <div class="qr-inner">
                {{-- QR statis dari public/images/QR.png --}}
                <img src="{{ asset('images/QR.png') }}" alt="QRIS Payment" />
              </div>
              <div class="qr-label">
                Scan dengan aplikasi mobile banking / e-wallet yang mendukung QRIS.
              </div>
              <div class="qr-channel">
                <i class="bi bi-qr-code"></i>
                <span>QRIS · <strong>Online</strong></span>
              </div>
            </div>

            <div class="info-banner">
              <i class="bi bi-exclamation-triangle"></i>
              <div class="info-banner-text">
                1 QR hanya untuk 1 transaksi.
                Jangan bagikan screenshot QR atau bukti pembayaran ke pihak lain di luar Campify.
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </main>

  {{-- FOOTER GLOBAL --}}
  <footer class="site-footer">
    <div class="container footer-main">
      <div>
        <a href="{{ route('catalog.user') }}" class="footer-brand">
          <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify" class="footer-logo">
          <div>
            <div class="footer-brand-title">Campify</div>
            <div class="footer-brand-sub">Where Campus Meets Creativity</div>
          </div>
        </a>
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

    <div class="container footer-bottom">
      <span>© {{ date('Y') }} Campify</span>
      <span>Made with ♥ by Campus Creators</span>
    </div>
  </footer>

  {{-- MODAL LOGOUT --}}
  <div class="backdrop-base" id="logout-modal">
    <div class="dialog-base">
      <h3>Keluar dari Campify?</h3>
      <p>Yakin mau keluar sekarang?</p>

      <div class="dialog-actions">
        <button type="button" class="btn-outline" id="logout-cancel">Tidak</button>
        <button type="button" class="btn-danger" id="logout-confirm">Ya, Keluar</button>
      </div>
    </div>
  </div>

  {{-- MODAL PEMBAYARAN BERHASIL --}}
  <div class="backdrop-base" id="payment-success-modal">
    <div class="dialog-base dialog-success">
      <div class="dialog-success-header">
        <div class="dialog-success-icon">
          <i class="bi bi-check-lg"></i>
        </div>
        <div>
          <h3>Pembayaran berhasil</h3>
          <p>
            Pembayaran untuk pesanan ini sudah diterima.
            Kamu akan diarahkan ke halaman ringkasan pesanan.
          </p>
        </div>
      </div>
      <div class="dialog-actions">
        <button type="button" class="btn-primary-sm" id="payment-success-ok">
          Lihat pesanan
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  // COUNTDOWN 2 MENIT (visual saja)
  (function(){
    const el = document.getElementById('countdown');
    if (!el) return;

    let remaining = 120; // detik

    function render() {
      const m = Math.floor(remaining / 60);
      const s = remaining % 60;
      el.textContent =
        String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
    }

    render();

    setInterval(function(){
      if (remaining <= 0) return; // stop di 00:00
      remaining--;
      render();
    }, 1000);
  })();

  // "SESSION" 10 DETIK DI BACKGROUND -> tandai order paid + popup sukses
  (function(){
    const payUrl        = "{{ $payUrl }}";
    const redirectUrl   = "{{ $ordersIndexUrl }}";
    const csrfToken     = "{{ csrf_token() }}";

    const modal         = document.getElementById('payment-success-modal');
    const btnOk         = document.getElementById('payment-success-ok');

    function openSuccessModal(){
      if (modal) {
        modal.classList.add('is-open');
      }
    }

    if (btnOk) {
      btnOk.addEventListener('click', function () {
        window.location.href = redirectUrl;
      });
    }

    // setelah 10 detik, anggap pembayaran selesai (dummy)
    setTimeout(function(){
      if (payUrl) {
        fetch(payUrl, {
          method: 'PATCH',
          headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({ via: 'qris_dummy' })
        })
          .then(function () {
            openSuccessModal();
          })
          .catch(function () {
            openSuccessModal();
          });
      } else {
        openSuccessModal();
      }
    }, 10000);
  })();

  // DROPDOWN PROFILE + MODAL LOGOUT
  (function () {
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
  })();
</script>
</body>
</html>
