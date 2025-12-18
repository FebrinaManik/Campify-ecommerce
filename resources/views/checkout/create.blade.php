{{-- resources/views/checkout/create.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Checkout</title>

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

    /* ========== HEADER (sesuai foto 1) ========== */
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

    /* HERO CHECKOUT */
    .checkout-hero{
      padding:22px 0 10px;
    }
    .checkout-hero-inner{
      border-radius:26px;
      padding:18px 20px 16px;
      background:
        radial-gradient(circle at 0% 0%,rgba(180,213,255,.6) 0%,transparent 55%),
        radial-gradient(circle at 100% 0%,rgba(226,232,255,.6) 0%,transparent 55%),
        linear-gradient(135deg,#ECFEFF 0%,#F9FAFF 40%,#FFFFFF 100%);
      border:1px solid rgba(209,213,219,.8);
      box-shadow:0 18px 40px rgba(148,163,184,.32);
    }
    .breadcrumb{
      font-size:.78rem;
      color:#9CA3AF;
      margin-bottom:6px;
    }
    .breadcrumb a{color:#9CA3AF;}
    .breadcrumb span.current{color:#6B7280;font-weight:500;}
    .checkout-title{
      font-size:1.4rem;
      font-weight:800;
      color:#111827;
      margin-bottom:4px;
    }
    .checkout-sub{
      font-size:.9rem;
      color:#4B5563;
      max-width:600px;
      margin-bottom:12px;
    }

    /* STEPS */
    .steps{
      display:flex;
      align-items:center;
      gap:8px;
      font-size:.78rem;
      color:#6B7280;
      margin-top:4px;
    }
    .step-pill{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:4px 10px;
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
      font-weight:500;
      white-space:nowrap;
    }
    .step-pill .step-index{
      width:18px;
      height:18px;
      border-radius:999px;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:.72rem;
      background:#E5E7EB;
      color:#374151;
      flex-shrink:0;
    }
    .step-pill.step-done{
      border-color:#A7F3D0;
      background:#ECFDF3;
      color:#166534;
    }
    .step-pill.step-done .step-index{
      background:#22C55E;
      color:#fff;
    }
    .step-pill.step-current{
      border-color:#4F46E5;
      background:linear-gradient(135deg,#4F46E5,#7C3AED);
      color:#fff;
    }
    .step-pill.step-current .step-index{
      background:rgba(255,255,255,.18);
      color:#fff;
    }
    .step-line{
      flex:1;
      height:1px;
      background:linear-gradient(90deg,rgba(148,163,184,.2),rgba(148,163,184,.6));
    }

    /* ALERT */
    .alert{
      border-radius:16px;
      padding:9px 12px;
      font-size:.82rem;
      margin-top:10px;
      display:flex;
      align-items:flex-start;
      gap:8px;
    }
    .alert-success{
      background:#ECFDF3;
      border:1px solid #BBF7D0;
      color:#166534;
    }
    .alert-error{
      background:#FEF2F2;
      border:1px solid #FECACA;
      color:#B91C1C;
    }

    /* MAIN LAYOUT */
    .checkout-main{
      padding:18px 0 32px;
    }
    .checkout-shell{
      border-radius:26px;
      background:linear-gradient(145deg,#F9FAFF 0%,#FFFFFF 45%,#EEF2FF 100%);
      box-shadow:0 20px 48px rgba(15,23,42,.08);
      padding:14px 16px 18px;
    }
    .checkout-layout{
      display:grid;
      grid-template-columns:minmax(0,2fr) minmax(260px,1fr);
      gap:18px;
      align-items:flex-start;
    }
    @media (max-width:880px){
      .checkout-layout{grid-template-columns:1fr;}
    }

    .checkout-card{
      background:#FFFFFF;
      border-radius:20px;
      border:1px solid #E5E7EB;
      box-shadow:0 16px 40px rgba(15,23,42,.07);
      padding:14px 15px 16px;
      margin-bottom:10px;
    }
    .checkout-card-title{
      font-size:1rem;
      font-weight:800;
      color:#111827;
      margin-bottom:6px;
    }
    .checkout-card-sub{
      font-size:.8rem;
      color:#6B7280;
      margin-bottom:12px;
    }

    /* FORM FIELDS */
    .form-grid{
      display:grid;
      grid-template-columns:repeat(2,minmax(0,1fr));
      gap:10px 12px;
    }
    @media (max-width:640px){
      .form-grid{grid-template-columns:1fr;}
    }
    .form-group{
      display:flex;
      flex-direction:column;
      gap:4px;
      margin-bottom:8px;
    }
    .form-label{
      font-size:.8rem;
      color:#4B5563;
      font-weight:600;
    }
    .form-label span{
      color:#DC2626;
    }
    .form-control,
    .form-select,
    .form-textarea{
      border-radius:12px;
      border:1px solid #E5E7EB;
      padding:7px 10px;
      font-size:.85rem;
      font-family:inherit;
      outline:none;
      background:#F9FAFB;
    }
    .form-control:focus,
    .form-select:focus,
    .form-textarea:focus{
      border-color:#A855F7;
      box-shadow:0 0 0 1px rgba(168,85,247,.3);
      background:#ffffff;
    }
    .form-textarea{
      min-height:80px;
      resize:vertical;
    }
    .form-help{
      font-size:.75rem;
      color:#9CA3AF;
    }
    .field-error{
      font-size:.75rem;
      color:#DC2626;
      margin-top:2px;
    }

    /* FIELD TERKUNCI */
    .locked-field{
      border-radius:12px;
      border:1px dashed #E5E7EB;
      background:#F9FAFB;
      padding:7px 10px;
      font-size:.85rem;
      color:#111827;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:8px;
    }
    .locked-main{
      overflow:hidden;
      text-overflow:ellipsis;
      white-space:nowrap;
    }
    .locked-note{
      font-size:.75rem;
      color:#9CA3AF;
      display:flex;
      align-items:center;
      gap:4px;
      white-space:nowrap;
    }
    .locked-note i{
      font-size:.9rem;
    }

    /* ITEM LIST DI CHECKOUT */
    .co-items{
      display:flex;
      flex-direction:column;
      gap:10px;
      margin-top:4px;
    }
    .co-item{
      display:grid;
      grid-template-columns:60px minmax(0,1.4fr) minmax(0,0.8fr);
      gap:10px;
      padding:8px 0;
      border-bottom:1px dashed #E5E7EB;
      font-size:.82rem;
    }
    .co-item:last-child{
      border-bottom:none;
    }
    @media (max-width:720px){
      .co-item{
        grid-template-columns:60px minmax(0,1.4fr);
        grid-template-rows:auto auto;
      }
      .co-item-right{
        grid-column:1 / -1;
        margin-top:4px;
      }
    }
    .co-thumb{
      width:60px;
      height:60px;
      border-radius:14px;
      background:#F3F4F6;
      overflow:hidden;
      display:flex;
      align-items:center;
      justify-content:center;
    }
    .co-thumb img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
    }
    .co-thumb span{
      font-size:.75rem;
      color:#9CA3AF;
      text-align:center;
      padding:0 6px;
    }
    .co-item-main{
      display:flex;
      flex-direction:column;
      gap:3px;
      min-width:0;
    }
    .co-item-name{
      font-weight:600;
      color:#111827;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }
    .co-item-store{
      font-size:.76rem;
      color:#6B7280;
    }
    .co-item-meta{
      font-size:.74rem;
      color:#9CA3AF;
    }
    .co-item-right{
      display:flex;
      flex-direction:column;
      align-items:flex-end;
      justify-content:center;
      gap:2px;
    }
    .co-item-qty{
      font-size:.78rem;
      color:#6B7280;
    }
    .co-item-price{
      font-size:.86rem;
      font-weight:600;
      color:var(--brand-2);
    }

    /* SUMMARY */
    .summary-card{
      position:sticky;
      top:96px;
    }
    .summary-row{
      display:flex;
      justify-content:space-between;
      align-items:center;
      font-size:.86rem;
      margin:4px 0;
      color:#4B5563;
    }
    .summary-row.total{
      margin-top:8px;
      padding-top:6px;
      border-top:1px dashed #E5E7EB;
      font-weight:700;
      color:#111827;
    }
    .summary-row.total span:last-child{
      font-size:1rem;
      color:var(--brand-2);
    }
    .summary-note{
      margin-top:8px;
      font-size:.75rem;
      color:#9CA3AF;
    }
    .summary-actions{
      margin-top:12px;
      display:flex;
      flex-direction:column;
      gap:8px;
    }
    .btn-primary{
      border:none;
      border-radius:999px;
      padding:9px 16px;
      font-size:.86rem;
      font-weight:600;
      background:var(--brand);
      color:#fff;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:6px;
      cursor:pointer;
      box-shadow:0 12px 28px rgba(107,67,186,.5);
      width:100%;
    }
    .btn-primary[disabled]{
      opacity:.6;
      cursor:not-allowed;
      box-shadow:none;
    }
    .btn-secondary{
      border-radius:999px;
      border:1px solid #E5E7EB;
      padding:8px 16px;
      font-size:.82rem;
      font-weight:600;
      background:#FFFFFF;
      color:#374151;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:6px;
      cursor:pointer;
      width:100%;
      text-decoration:none;
    }
    .btn-secondary i,
    .btn-primary i{font-size:.95rem;}

    /* ========== FOOTER (sesuai foto 2) ========== */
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
    @media (max-width:640px){
      .header-inner{padding-inline:4px;}
      .footer-main{grid-template-columns:1fr;}
      .footer-bottom{flex-direction:column;align-items:flex-start;}
    }
  </style>
</head>
<body>
@php
  /** @var \Illuminate\Support\Collection|\App\Models\CartItem[] $items */
  $items = $items ?? collect();
  $cartCount = $items->sum('qty');

  $subtotal = 0;
  foreach ($items as $it) {
      $price = $it->price ?? optional($it->product)->price ?? 0;
      $subtotal += $price * (int)$it->qty;
  }
  $shipping = $shipping ?? 0;
  $grandTotal = $subtotal + $shipping;
  $user = auth()->user();
@endphp

  {{-- HEADER --}}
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

  <main>
    {{-- HERO --}}
    <section class="checkout-hero">
      <div class="container">
        <div class="checkout-hero-inner">
          <div class="breadcrumb">
            <a href="{{ route('catalog.user') }}">Beranda</a>
            <span> / </span>
            <a href="{{ route('cart.index') }}">Keranjang</a>
            <span> / </span>
            <span class="current">Checkout</span>
          </div>
          <div class="checkout-title">Checkout</div>
          <div class="checkout-sub">
            Barang akan diambil di area kampus. Cek ulang pesananmu dan, bila perlu, tambahkan catatan lokasi / jam ketemuan untuk penjual.
          </div>

          <div class="steps">
            <div class="step-pill step-done">
              <span class="step-index"><i class="bi bi-check2"></i></span>
              <span>Keranjang</span>
            </div>
            <div class="step-line"></div>
            <div class="step-pill step-current">
              <span class="step-index">2</span>
              <span>Checkout</span>
            </div>
            <div class="step-line"></div>
            <div class="step-pill">
              <span class="step-index">3</span>
              <span>Pembayaran</span>
            </div>
          </div>

          @if(session('success'))
            <div class="alert alert-success">
              <i class="bi bi-check-circle"></i>
              <span>{{ session('success') }}</span>
            </div>
          @endif

          @if(session('error'))
            <div class="alert alert-error">
              <i class="bi bi-exclamation-triangle"></i>
              <span>{{ session('error') }}</span>
            </div>
          @endif

          @if($errors->any())
            <div class="alert alert-error">
              <i class="bi bi-exclamation-triangle"></i>
              <span>
                Ada beberapa data yang perlu dicek lagi. Silakan periksa formulir di bawah.
              </span>
            </div>
          @endif
        </div>
      </div>
    </section>

    {{-- MAIN CHECKOUT --}}
    <section class="checkout-main">
      <div class="container">
        <div class="checkout-shell">
          @if($items->isEmpty())
            <div style="text-align:center;padding:24px 10px 10px;">
              <p style="font-size:.95rem;color:#6B7280;margin-bottom:10px;">
                Tidak ada item yang dipilih untuk checkout.
              </p>
              <a href="{{ route('cart.index') }}" class="btn-secondary" style="max-width:260px;margin:0 auto;">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke keranjang</span>
              </a>
            </div>
          @else
            <form method="POST" action="{{ route('checkout.store') }}">
              @csrf

              {{-- hidden cart item ids --}}
              @foreach($items as $item)
                <input type="hidden" name="items[]" value="{{ $item->id }}">
              @endforeach

              <div class="checkout-layout">
                {{-- LEFT: DATA PEMESAN & LOKASI KAMPUS --}}
                <div>
                  {{-- Data pemesan (TERKUNCI) --}}
                  <div class="checkout-card">
                    <div class="checkout-card-title">Data pemesan</div>
                    <div class="checkout-card-sub">
                      Diambil dari profil akun kamu dan tidak bisa diubah di halaman ini.
                    </div>

                    <div class="form-grid">
                      {{-- Nama --}}
                      <div class="form-group">
                        <label class="form-label">Nama lengkap</label>
                        <div class="locked-field">
                          <div class="locked-main">
                            {{ $user->name ?? 'Nama belum diisi' }}
                          </div>
                          <div class="locked-note">
                            <i class="bi bi-lock"></i>
                            <span>Ubah di halaman profil</span>
                          </div>
                        </div>
                        <input type="hidden" name="customer_name" value="{{ $user->name ?? '' }}">
                        @error('customer_name')
                          <div class="field-error">{{ $message }}</div>
                        @enderror
                      </div>

                      {{-- WhatsApp --}}
                      <div class="form-group">
                        <label class="form-label">Nomor WhatsApp</label>
                        <div class="locked-field">
                          <div class="locked-main">
                            {{ $user->phone ?? 'Belum diisi' }}
                          </div>
                          <div class="locked-note">
                            <i class="bi bi-lock"></i>
                            <span>Ubah di halaman profil</span>
                          </div>
                        </div>
                        <input type="hidden" name="customer_phone" value="{{ $user->phone ?? '' }}">
                        @error('customer_phone')
                          <div class="field-error">{{ $message }}</div>
                        @enderror
                      </div>

                      {{-- Email --}}
                      <div class="form-group">
                        <label class="form-label">Email</label>
                        <div class="locked-field">
                          <div class="locked-main">
                            {{ $user->email ?? 'Belum diisi' }}
                          </div>
                          <div class="locked-note">
                            <i class="bi bi-lock"></i>
                            <span>Ikut akun kamu</span>
                          </div>
                        </div>
                        <input type="hidden" name="customer_email" value="{{ $user->email ?? '' }}">
                        @error('customer_email')
                          <div class="field-error">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>
                  </div>

                  {{-- Lokasi pengambilan di kampus / catatan --}}
                  <div class="checkout-card">
                    <div class="checkout-card-title">Lokasi pengambilan / ketemuan</div>
                    <div class="checkout-card-sub">
                      Barang diambil di area kampus. Kamu bisa isi lokasi spesifik atau catatan ketemuan.
                    </div>

                    <div class="form-group">
                      <label class="form-label">Lokasi / gedung</label>
                      <input
                        type="text"
                        name="shipping_address"
                        class="form-control"
                        placeholder="Contoh: Lobi Gedung A / Kantin utama / Parkiran belakang"
                        value="{{ old('shipping_address') }}"
                      >
                      @error('shipping_address')
                        <div class="field-error">{{ $message }}</div>
                      @enderror
                    </div>

                    <div class="form-group">
                      <label class="form-label">Catatan untuk penjual</label>
                      <textarea
                        name="shipping_note"
                        class="form-textarea"
                        placeholder="Contoh: Ketemu jam 12.00 saat istirahat / titip di resepsionis / chat dulu sebelum serah terima."
                      >{{ old('shipping_note') }}</textarea>
                      @error('shipping_note')
                        <div class="field-error">{{ $message }}</div>
                      @enderror
                    </div>

                    <div class="form-group">
                      <label class="form-label">Metode pembayaran <span>*</span></label>
                      <select name="payment_method" class="form-select" required>
                        <option value="" disabled {{ old('payment_method') ? '' : 'selected' }}>Pilih metode</option>
                        <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>
                          QRIS Toko
                        </option>
                        <option value="cod" {{ old('payment_method') === 'cod' ? 'selected' : '' }}>
                          COD / Bayar di tempat (ketemuan)
                        </option>
                      </select>
                      <div class="form-help">
                        QRIS: bayar via scan. COD: bayar cash saat ketemuan / barang diterima.
                      </div>
                      @error('payment_method')
                        <div class="field-error">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                </div>

                {{-- RIGHT: RINGKASAN --}}
                <aside class="checkout-card summary-card">
                  <div class="checkout-card-title">Ringkasan pembayaran</div>
                  <div class="checkout-card-sub">
                    Cek kembali item yang akan kamu pesan.
                  </div>

                  {{-- List item --}}
                  <div class="co-items">
                    @foreach($items as $item)
                      @php
                        $product = $item->product;
                        $store   = optional($product)->store;
                        $price   = $item->price ?? optional($product)->price ?? 0;
                        $line    = $price * (int)$item->qty;
                        $imgPath = $product?->thumbnail_path ?? $product?->image;
                      @endphp

                      <div class="co-item">
                        <div class="co-thumb">
                          @if($product && $imgPath)
                            <img src="{{ asset('storage/'.$imgPath) }}" alt="{{ $product->name }}">
                          @else
                            <span>Belum ada foto</span>
                          @endif
                        </div>

                        <div class="co-item-main">
                          <div class="co-item-name" title="{{ $product->name ?? 'Produk dihapus' }}">
                            {{ \Illuminate\Support\Str::limit($product->name ?? 'Produk tidak tersedia', 40) }}
                          </div>
                          <div class="co-item-store">
                            <i class="bi bi-shop"></i>
                            {{ $store->name ?? 'Toko Mahasiswa' }}
                          </div>
                          <div class="co-item-meta">
                            Qty: {{ $item->qty }}
                            @if($product && $product->stock <= 0)
                              • <span style="color:#DC2626;">stok habis?</span>
                            @endif
                          </div>
                        </div>

                        <div class="co-item-right">
                          <div class="co-item-qty">
                            Rp {{ number_format($price,0,',','.') }} × {{ $item->qty }}
                          </div>
                          <div class="co-item-price">
                            Rp {{ number_format($line,0,',','.') }}
                          </div>
                        </div>
                      </div>
                    @endforeach
                  </div>

                  <div class="summary-row" style="margin-top:10px;">
                    <span>Subtotal ({{ $cartCount }} item)</span>
                    <span>Rp {{ number_format($subtotal,0,',','.') }}</span>
                  </div>
                  <div class="summary-row">
                    <span>Perkiraan ongkir</span>
                    <span>Rp {{ number_format($shipping,0,',','.') }}</span>
                  </div>

                  <div class="summary-row total">
                    <span>Total</span>
                    <span>Rp {{ number_format($grandTotal,0,',','.') }}</span>
                  </div>

                  <div class="summary-note">
                    Untuk pengambilan di kampus biasanya tidak ada ongkir, kecuali disepakati lain dengan penjual.
                    Pastikan nomor WhatsApp kamu bisa dihubungi untuk atur waktu &amp; lokasi ketemuan.
                  </div>

                  <div class="summary-actions">
                    <button type="submit" class="btn-primary" {{ $cartCount === 0 ? 'disabled' : '' }}>
                      <i class="bi bi-check2-circle"></i>
                      <span>Buat pesanan sekarang</span>
                    </button>

                    <a href="{{ route('cart.index') }}" class="btn-secondary">
                      <i class="bi bi-arrow-left"></i>
                      <span>Kembali ke keranjang</span>
                    </a>
                  </div>
                </aside>
              </div>
            </form>
          @endif
        </div>
      </div>
    </section>
  </main>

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

  {{-- FOOTER --}}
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

  {{-- SCRIPT: dropdown profile + logout --}}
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
    });
  </script>
</body>
</html>
