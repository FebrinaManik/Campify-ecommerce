{{-- resources/views/shop/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Produk</title>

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
      background:
        radial-gradient(circle at top left,#EEF2FF 0%,#F9FAFB 40%,#FFFFFF 100%);
    }
    .container{max-width:1160px;margin:0 auto;padding:0 18px}
    a{text-decoration:none;color:inherit}

    /* NAVBAR */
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
    }

    /* PAGE HEADER */
    .page-header{
      padding:22px 0 10px;
    }
    .page-header-inner{
      position:relative;
      border-radius:26px;
      padding:18px 22px 18px;
      background:
        radial-gradient(circle at 0% 0%,rgba(180,213,255,.9) 0%,transparent 55%),
        radial-gradient(circle at 100% 0%,rgba(226,232,255,.9) 0%,transparent 55%),
        linear-gradient(135deg,#ECFEFF 0%,#F9FAFF 40%,#FFFFFF 100%);
      border:1px solid rgba(209,213,219,.9);
      box-shadow:
        0 18px 50px rgba(15,23,42,.20),
        0 0 0 1px rgba(255,255,255,.7) inset;
      display:grid;
      grid-template-columns:1.1fr .9fr;
      gap:20px;
      align-items:center;
      overflow:hidden;
    }
    .page-header-inner::after{
      content:"";
      position:absolute;
      width:220px;
      height:220px;
      border-radius:999px;
      background:radial-gradient(circle,#C4B5FD 0%,transparent 70%);
      opacity:.45;
      right:-60px;
      bottom:-80px;
      pointer-events:none;
    }
    .page-header-main{
      max-width:560px;
      position:relative;
      z-index:1;
    }
    .breadcrumb{
      font-size:.78rem;
      color:#9CA3AF;
      margin-bottom:6px;
    }
    .breadcrumb a{color:#9CA3AF;}
    .breadcrumb span.current{color:#6B7280;font-weight:500;}
    .page-title{
      font-size:1.5rem;
      font-weight:800;
      color:#111827;
      margin-bottom:6px;
    }
    .page-sub{
      font-size:.9rem;
      color:#4B5563;
      max-width:520px;
      margin-bottom:10px;
    }
    .page-header-meta-row{
      display:flex;
      flex-wrap:wrap;
      gap:8px;
      margin-top:6px;
    }
    .page-header-pill{
      padding:7px 11px;
      border-radius:999px;
      font-size:.78rem;
      font-weight:600;
      background:rgba(79,70,229,.08);
      color:#312E81;
      border:1px solid rgba(129,140,248,.35);
      display:inline-flex;
      align-items:center;
      gap:6px;
      backdrop-filter:blur(10px);
    }
    .page-header-pill i{
      font-size:.9rem;
    }
    .page-header-stat{
      padding:7px 10px;
      border-radius:999px;
      font-size:.78rem;
      font-weight:500;
      background:rgba(15,23,42,.04);
      color:#4B5563;
      display:inline-flex;
      align-items:center;
      gap:6px;
    }
    .page-header-stat span.badge-dot{
      width:8px;
      height:8px;
      border-radius:999px;
      background:radial-gradient(circle at 30% 30%,#22C55E,#166534);
      box-shadow:0 0 0 4px rgba(34,197,94,.4);
    }
    .page-header-figure-wrap{
      position:relative;
      z-index:1;
    }
    .page-header-figure{
      border-radius:22px;
      overflow:hidden;
      background:#0f172a;
      box-shadow:0 18px 40px rgba(15,23,42,.45);
      min-height:160px;
    }
    .page-header-figure img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
      transform:scale(1.02);
    }
    .page-header-badge{
      position:absolute;
      left:12px;
      bottom:10px;
      padding:6px 10px;
      border-radius:999px;
      font-size:.75rem;
      font-weight:600;
      background:rgba(15,23,42,.78);
      color:#E5E7EB;
      display:inline-flex;
      align-items:center;
      gap:6px;
      backdrop-filter:blur(10px);
    }
    .page-header-badge i{
      color:#FACC15;
    }

    /* MAIN GRID */
    .page-main{
      padding:18px 0 28px;
    }
    .shop-shell{
      border-radius:28px;
      background:linear-gradient(145deg,#F9FAFF 0%,#FFFFFF 35%,#EEF2FF 100%);
      box-shadow:0 20px 48px rgba(15,23,42,.09);
      padding:16px 18px 20px;
    }
    .shop-grid{
      display:grid;
      grid-template-columns:260px minmax(0,1fr);
      gap:20px;
      align-items:flex-start;
    }

    /* FILTER COLUMN */
    .filter-card{
      background:linear-gradient(180deg,#FFFFFF 0%,#F9FAFB 100%);
      border-radius:22px;
      border:1px solid #E5E7EB;
      box-shadow:0 14px 32px rgba(15,23,42,.06);
      padding:14px 14px 16px;
      position:sticky;
      top:86px;
    }
    .filter-title{
      font-size:.95rem;
      font-weight:700;
      margin-bottom:10px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      color:#111827;
    }
    .filter-title-left{
      display:flex;
      align-items:center;
      gap:8px;
    }
    .filter-title-icon{
      width:28px;
      height:28px;
      border-radius:999px;
      display:flex;
      align-items:center;
      justify-content:center;
      background:radial-gradient(circle at 30% 20%,#C4B5FD,#4C1D95);
      color:#EEF2FF;
      font-size:.9rem;
      box-shadow:0 8px 18px rgba(79,70,229,.45);
    }
    .filter-reset-link{
      font-size:.78rem;
      color:#6B7280;
      text-decoration:underline;
    }
    .filter-group{
      border-top:1px dashed #E5E7EB;
      padding-top:10px;
      margin-top:10px;
    }
    .filter-group:first-of-type{
      border-top:none;
      padding-top:0;
      margin-top:0;
    }
    .filter-group-label{
      font-size:.85rem;
      font-weight:600;
      color:#374151;
      margin-bottom:6px;
      display:flex;
      align-items:center;
      gap:6px;
    }
    .filter-group-label i{
      font-size:.9rem;
      color:#9CA3AF;
    }
    .filter-hint{
      font-size:.74rem;
      color:#9CA3AF;
      margin-top:2px;
    }

    .filter-tags-row{
      display:flex;
      flex-wrap:wrap;
      gap:6px;
      margin-top:4px;
    }
    .tag-pill{
      border-radius:999px;
      padding:4px 9px;
      font-size:.76rem;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
      color:#4B5563;
      cursor:pointer;
      display:inline-flex;
      align-items:center;
      gap:4px;
      transition:background .15s ease, border-color .15s ease, color .15s ease, transform .15s ease;
    }
    .tag-pill span.hash{
      color:#9CA3AF;
    }
    .tag-pill:hover{
      background:#EEF2FF;
      border-color:#CBD5F5;
      transform:translateY(-1px);
    }
    .tag-pill.is-active{
      background:#EEF2FF;
      border-color:var(--brand);
      color:var(--brand-2);
    }

    .filter-pill-row{
      display:flex;
      flex-wrap:wrap;
      gap:6px;
      margin-top:4px;
    }
    .filter-pill-row.is-category{
      flex-wrap:nowrap;
      flex-direction:column;
      align-items:stretch;
    }
    .filter-pill-row.is-category .filter-pill{
      width:100%;
      justify-content:flex-start;
    }

    .filter-pill{
      border-radius:999px;
      padding:4px 9px;
      font-size:.78rem;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
      color:#4B5563;
      cursor:pointer;
      display:inline-flex;
      align-items:center;
      gap:6px;
      transition:background .15s ease, border-color .15s ease, color .15s ease, transform .15s ease;
    }
    .filter-pill input{display:none;}
    .filter-pill span.dot{
      width:9px;
      height:9px;
      border-radius:999px;
      background:#E5E7EB;
    }
    .filter-pill.is-active,
    .filter-pill:has(input:checked){
      background:#F5ECFF;
      border-color:var(--brand);
      color:var(--brand-2);
      transform:translateY(-1px);
      box-shadow:0 8px 18px rgba(107,67,186,.22);
    }
    .filter-pill.is-active span.dot,
    .filter-pill:has(input:checked) span.dot{
      background:var(--brand);
    }
    .filter-apply{
      margin-top:12px;
      width:100%;
      border-radius:999px;
      border:none;
      background:var(--brand);
      color:#fff;
      font-size:.84rem;
      font-weight:600;
      padding:8px 10px;
      cursor:pointer;
      box-shadow:0 12px 28px rgba(107,67,186,.45);
      display:flex;
      align-items:center;
      justify-content:center;
      gap:6px;
      transition:transform .15s ease, box-shadow .15s ease, filter .15s ease;
    }
    .filter-apply i{font-size:.9rem;}
    .filter-apply:hover{
      transform:translateY(-1px);
      box-shadow:0 16px 36px rgba(107,67,186,.55);
      filter:brightness(1.03);
    }

    .shop-content-card{
      background:#ffffff;
      border-radius:22px;
      border:1px solid #E5E7EB;
      box-shadow:0 16px 40px rgba(15,23,42,.07);
      padding:14px 16px 18px;
    }

    /* STRIP KATEGORI */
    .shop-cat-strip{
      display:grid;
      grid-template-columns:repeat(3,minmax(0,1fr));
      gap:12px;
      padding-bottom:4px;
      margin-bottom:12px;
    }
    @media (max-width:720px){
      .shop-cat-strip{
        grid-template-columns:1fr;
      }
    }

    .shop-cat-pill{
      border-radius:18px;
      padding:10px 14px;
      display:flex;
      align-items:center;
      justify-content:flex-start;
      gap:12px;
      font-size:.9rem;
      font-weight:700;
      cursor:pointer;
      border:2px solid transparent;
      color:#0F172A;
      transition:
        transform .16s ease,
        box-shadow .16s ease,
        border-color .16s ease,
        filter .16s ease;
    }
    .shop-cat-fashion{background:#FBBF24;}
    .shop-cat-food{background:#22C55E;}
    .shop-cat-service{background:#8B5CF6;}

    .shop-cat-text{
      display:flex;
      flex-direction:column;
      color:#F9FAFB;
    }
    .shop-cat-text .title{
      font-weight:700;
      font-size:.96rem;
    }
    .shop-cat-text .sub{
      font-size:.78rem;
      font-weight:500;
      opacity:.9;
    }

    .shop-cat-icon{
      width:58px;
      height:58px;
      border-radius:12px;
      overflow:hidden;
      display:flex;
      align-items:center;
      justify-content:center;
      background:rgba(255,255,255,.08);
      flex-shrink:0;
    }
    .shop-cat-icon img{
      width:100%;
      height:100%;
      object-fit:contain;
      display:block;
    }

    .shop-cat-pill.is-active,
    .shop-cat-pill:hover{
      transform:translateY(-2px);
      box-shadow:0 14px 32px rgba(15,23,42,.25);
      border-color:rgba(255,255,255,.9);
      filter:brightness(1.02);
    }

    /* TOPBAR & GRID PRODUK */
    .shop-topbar{
      display:flex;
      flex-wrap:wrap;
      justify-content:space-between;
      align-items:flex-start;
      gap:10px;
      padding:10px 12px;
      border-radius:14px;
      background:#F9FAFB;
      border:1px solid #E5E7EB;
      margin-bottom:12px;
    }
    .shop-count{
      font-size:.82rem;
      color:#6B7280;
    }
    .shop-active-filters{
      display:flex;
      flex-wrap:wrap;
      gap:6px;
      margin-top:6px;
    }
    .filter-chip{
      font-size:.76rem;
      border-radius:999px;
      padding:3px 8px;
      border:1px solid #E5E7EB;
      background:#FFFFFF;
      color:#4B5563;
      display:inline-flex;
      align-items:center;
      gap:4px;
    }
    .filter-chip i{
      font-size:.8rem;
      color:#9CA3AF;
    }
    .shop-sort{
      display:flex;
      align-items:center;
      gap:8px;
      font-size:.82rem;
    }
    .shop-sort select{
      border-radius:999px;
      border:1px solid #E5E7EB;
      padding:6px 10px;
      font-size:.82rem;
      background:#FFFFFF;
      outline:none;
      color:#374151;
    }

    .products-grid{
      display:grid;
      grid-template-columns:repeat(4,minmax(0,1fr));
      gap:14px;
    }
    @media (max-width:1100px){
      .products-grid{grid-template-columns:repeat(3,minmax(0,1fr));}
    }
    @media (max-width:880px){
      .shop-grid{grid-template-columns:1fr;}
      .filter-card{position:static;}
      .products-grid{grid-template-columns:repeat(3,minmax(0,1fr));}
    }
    @media (max-width:720px){
      .products-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
    }

    /* === CARD PRODUK: DIUPDATE AGAR MIRIP SCREENSHOT === */
    .product-card{
      border-radius:26px;
      background:#ffffff;
      border:none;
      overflow:hidden;
      box-shadow:0 18px 40px rgba(15,23,42,.10);
      display:flex;
      flex-direction:column;
      text-decoration:none;
      color:inherit;
      transition:transform .16s ease, box-shadow .16s ease, filter .16s ease;
    }
    .product-card:hover{
      transform:translateY(-3px);
      box-shadow:0 22px 46px rgba(15,23,42,.16);
      filter:brightness(1.02);
    }

    .product-thumb{
      width:100%;
      height:180px;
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
      display:block;
      transform:scale(1.02);
      transition:transform .22s ease;
    }
    .product-card:hover .product-thumb img{
      transform:scale(1.06);
    }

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

    .product-body{
      padding:12px 14px 14px;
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
    .product-meta{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:6px;
    }
    .product-price{
      font-size:.88rem;
      font-weight:700;
      color:var(--brand-2);
    }
    .product-tag{
      font-size:.7rem;
      padding:2px 8px;
      border-radius:999px;
      background:#EEF2FF;
      color:#4C1D95;
      font-weight:600;
    }
    .pagination-wrap{
      margin-top:18px;
      display:flex;
      justify-content:center;
    }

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
      .footer-grid{grid-template-columns:1fr 1fr;}
      .page-header-inner{
        grid-template-columns:1fr;
      }
    }
    @media (max-width:640px){
      .nav-wrap{gap:12px;}
      .nav-links{display:none;}
      .page-header-inner{
        grid-template-columns:1fr;
      }
      .page-header-figure-wrap{
        order:-1;
        margin-bottom:8px;
      }
      .footer-grid{grid-template-columns:1fr;}
      .copyright{flex-direction:column;gap:6px;}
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
          <a href="{{ route('shop.index') }}" class="active">Produk</a>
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

  @php
    $sort             = request('sort','latest');
    $selectedCategory = request('category');
    $q                = trim(request('q',''));
    $qLower           = strtolower($q);
  @endphp

  <main>
    {{-- HEADER --}}
    <section class="page-header">
      <div class="container">
        <div class="page-header-inner">
          <div class="page-header-main">
            <div class="breadcrumb">
              <a href="{{ route('catalog.user') }}">Beranda</a>
              <span> / </span>
              <span class="current">Produk</span>
            </div>
            <div class="page-title">Jelajahi Produk Campify</div>
            <div class="page-sub">
              Dari merch, snack, sampai jasa kreatif. Gunakan filter di kiri, kategori di atas,
              dan sort harga untuk menemukan produk paling relevan buat aktivitas kampusmu.
            </div>
            <div class="page-header-meta-row">
              <div class="page-header-pill">
                <i class="bi bi-bag-check"></i>
                <span>Semua karya mahasiswa, di satu tempat.</span>
              </div>
              <div class="page-header-stat">
                <span class="badge-dot"></span>
                <span>Transaksi terkurasikan untuk lingkungan kampus.</span>
              </div>
            </div>
          </div>

          <div class="page-header-figure-wrap">
            <div class="page-header-figure">
              <img src="{{ asset('images/Pradita.png') }}" alt="Ilustrasi produk Campify">
            </div>
            <div class="page-header-badge">
              <i class="bi bi-stars"></i>
              <span>Temukan produk yang lahir dari ide teman kampusmu.</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- MAIN GRID --}}
    <section class="page-main">
      <div class="container">
        <div class="shop-shell">
          <div class="shop-grid">
            {{-- FILTERS --}}
            <aside>
              <form class="filter-card" action="{{ route('shop.index') }}" method="GET">
                <div class="filter-title">
                  <div class="filter-title-left">
                    <div class="filter-title-icon">
                      <i class="bi bi-sliders"></i>
                    </div>
                    <span>Filter &amp; Discover</span>
                  </div>
                  <a href="{{ route('shop.index') }}" class="filter-reset-link">Reset</a>
                </div>

                {{-- TAG POPULER --}}
                <div class="filter-group">
                  <div class="filter-group-label">
                    <i class="bi bi-hash"></i>
                    <span>Tag populer</span>
                  </div>
                  <div class="filter-hint">Klik salah satu tag untuk mencari produk dengan kata kunci tertentu.</div>
                  <input type="hidden" name="q" id="filter-tag-q" value="{{ $q }}">
                  <div class="filter-tags-row">
                    <button type="button" class="tag-pill {{ $qLower === 'merch' ? 'is-active' : '' }}" data-tag="merch">
                      <span class="hash">#</span><span>merch</span>
                    </button>
                    <button type="button" class="tag-pill {{ $qLower === 'snack' ? 'is-active' : '' }}" data-tag="snack">
                      <span class="hash">#</span><span>snack</span>
                    </button>
                    <button type="button" class="tag-pill {{ $qLower === 'kopi' ? 'is-active' : '' }}" data-tag="kopi">
                      <span class="hash">#</span><span>kopi</span>
                    </button>
                    <button type="button" class="tag-pill {{ $qLower === 'design' ? 'is-active' : '' }}" data-tag="design">
                      <span class="hash">#</span><span>design</span>
                    </button>
                    <button type="button" class="tag-pill {{ $qLower === 'event' ? 'is-active' : '' }}" data-tag="event">
                      <span class="hash">#</span><span>event</span>
                    </button>
                  </div>
                </div>

                {{-- HARGA --}}
                <div class="filter-group">
                  <div class="filter-group-label">
                    <i class="bi bi-cash-coin"></i>
                    <span>Harga</span>
                  </div>
                  <div class="filter-hint">Pilih bagaimana kamu ingin mengurutkan harga.</div>
                  <div class="filter-pill-row">
                    <label class="filter-pill {{ $sort === 'price_asc' ? 'is-active' : '' }}">
                      <input type="radio" name="sort" value="price_asc" {{ $sort === 'price_asc' ? 'checked' : '' }}>
                      <span class="dot"></span>
                      <span>Termurah dulu</span>
                    </label>
                    <label class="filter-pill {{ $sort === 'price_desc' ? 'is-active' : '' }}">
                      <input type="radio" name="sort" value="price_desc" {{ $sort === 'price_desc' ? 'checked' : '' }}>
                      <span class="dot"></span>
                      <span>Termahal dulu</span>
                    </label>
                  </div>
                </div>

                {{-- KATEGORI --}}
                <div class="filter-group">
                  <div class="filter-group-label">
                    <i class="bi bi-grid-3x3-gap"></i>
                    <span>Kategori</span>
                  </div>
                  <div class="filter-hint">Fokus ke jenis produk yang ingin kamu lihat.</div>
                  <div class="filter-pill-row is-category">
                    <label class="filter-pill {{ $selectedCategory === 'fashion' ? 'is-active' : '' }}">
                      <input type="radio" name="category" value="fashion" {{ $selectedCategory === 'fashion' ? 'checked' : '' }}>
                      <span class="dot"></span>
                      <span>Fashion &amp; Stuff</span>
                    </label>
                    <label class="filter-pill {{ $selectedCategory === 'food' ? 'is-active' : '' }}">
                      <input type="radio" name="category" value="food" {{ $selectedCategory === 'food' ? 'checked' : '' }}>
                      <span class="dot"></span>
                      <span>Food &amp; Drinks</span>
                    </label>
                    <label class="filter-pill {{ $selectedCategory === 'service' ? 'is-active' : '' }}">
                      <input type="radio" name="category" value="service" {{ $selectedCategory === 'service' ? 'checked' : '' }}>
                      <span class="dot"></span>
                      <span>Service &amp; Others</span>
                    </label>
                  </div>
                </div>

                <button type="submit" class="filter-apply">
                  <i class="bi bi-funnel"></i>
                  <span>Terapkan Filter</span>
                </button>
              </form>
            </aside>

            {{-- CONTENT --}}
            <section>
              <div class="shop-content-card">

                {{-- STRIP KATEGORI 3 KARTU DENGAN FOTO --}}
                <div class="shop-cat-strip">
                  <a
                    href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => 'fashion'])) }}"
                    class="shop-cat-pill shop-cat-fashion {{ $selectedCategory === 'fashion' ? 'is-active' : '' }}"
                  >
                    <span class="shop-cat-icon">
                      <img src="{{ asset('images/Fashion & Stuff.png') }}" alt="Fashion & Stuff">
                    </span>
                    <div class="shop-cat-text">
                      <span class="title">Fashion &amp; Stuff</span>
                      <span class="sub">Merch, apparel, aksesoris</span>
                    </div>
                  </a>

                  <a
                    href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => 'food'])) }}"
                    class="shop-cat-pill shop-cat-food {{ $selectedCategory === 'food' ? 'is-active' : '' }}"
                  >
                    <span class="shop-cat-icon">
                      <img src="{{ asset('images/Food & Drinks.png') }}" alt="Food & Drinks">
                    </span>
                    <div class="shop-cat-text">
                      <span class="title">Food &amp; Drinks</span>
                      <span class="sub">Snack, minuman, kopi</span>
                    </div>
                  </a>

                  <a
                    href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => 'service'])) }}"
                    class="shop-cat-pill shop-cat-service {{ $selectedCategory === 'service' ? 'is-active' : '' }}"
                  >
                    <span class="shop-cat-icon">
                      <img src="{{ asset('images/Service & Others.png') }}" alt="Service & Others">
                    </span>
                    <div class="shop-cat-text">
                      <span class="title">Service &amp; Others</span>
                      <span class="sub">Jasa desain, event, dll.</span>
                    </div>
                  </a>
                </div>

                @php
                  $total   = $products->total();
                  $perPage = $products->perPage();
                  $current = $products->currentPage();
                  $from    = $total ? (($current - 1) * $perPage) + 1 : 0;
                  $to      = $total ? min($total, $current * $perPage) : 0;

                  $categoryLabel = match($selectedCategory){
                    'fashion' => 'Fashion & Stuff',
                    'food'    => 'Food & Drinks',
                    'service' => 'Service & Others',
                    default   => null,
                  };
                @endphp

                <div class="shop-topbar">
                  <div>
                    <div class="shop-count">
                      Menampilkan {{ $from }}–{{ $to }} dari {{ $total }} produk
                    </div>
                    <div class="shop-active-filters">
                      @if($q !== '')
                        <span class="filter-chip">
                          <i class="bi bi-search"></i>
                          <span>Keyword: "{{ $q }}"</span>
                        </span>
                      @endif

                      @if($categoryLabel)
                        <span class="filter-chip">
                          <i class="bi bi-grid-3x3-gap"></i>
                          <span>Kategori: {{ $categoryLabel }}</span>
                        </span>
                      @endif

                      @if($sort === 'price_asc')
                        <span class="filter-chip">
                          <i class="bi bi-cash-coin"></i>
                          <span>Harga: Termurah dulu</span>
                        </span>
                      @elseif($sort === 'price_desc')
                        <span class="filter-chip">
                          <i class="bi bi-cash-coin"></i>
                          <span>Harga: Termahal dulu</span>
                        </span>
                      @endif

                      @if(!$q && !$categoryLabel && !in_array($sort, ['price_asc','price_desc']))
                        <span class="filter-chip">
                          <i class="bi bi-info-circle"></i>
                          <span>Belum ada filter aktif. Gunakan panel kiri untuk mempersempit hasil.</span>
                        </span>
                      @endif
                    </div>
                  </div>

                  <div class="shop-sort">
                    <span>Urutkan:</span>
                    <form action="{{ route('shop.index') }}" method="GET">
                      @foreach(request()->except('sort','page') as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                      @endforeach
                      <select name="sort" onchange="this.form.submit()">
                        <option value="latest"     {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_asc"  {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke tinggi</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke rendah</option>
                        <option value="popular"    {{ $sort === 'popular' ? 'selected' : '' }}>Paling laris / populer</option>
                      </select>
                    </form>
                  </div>
                </div>

                @if($products->isEmpty())
                  <p style="font-size:.86rem;color:#6B7280;margin-top:8px;">
                    Belum ada produk yang cocok dengan filtermu. Coba ubah kategori, keyword (di navbar), atau urutan harga.
                  </p>
                @else
                  <div class="products-grid">
                    @foreach($products as $product)
                      <a href="{{ route('shop.show', $product->id) }}" class="product-card">
                        <div class="product-thumb">
                          <img src="{{ $product->image_url }}" alt="{{ $product->name ?? 'Produk' }}">
                        </div>
                        <div class="product-body">
                          <div class="product-name" title="{{ $product->name }}">
                            {{ \Illuminate\Support\Str::limit($product->name, 40) }}
                          </div>
                          <div class="product-store">
                            {{ optional($product->store)->name ?? 'Toko Mahasiswa' }}
                          </div>
                          <div class="product-meta">
                            <div class="product-price">
                              Rp {{ number_format($product->price,0,',','.') }}
                            </div>
                            @if(isset($product->category) && $product->category)
                              <div class="product-tag">
                                {{ $product->category->name }}
                              </div>
                            @endif
                          </div>
                        </div>
                      </a>
                    @endforeach
                  </div>

                  <div class="pagination-wrap">
                    {{ $products->onEachSide(1)->links() }}
                  </div>
                @endif
              </div>
            </section>
          </div>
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

  {{-- SCRIPT --}}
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

      /* SEARCH BY TAGS (sidebar -> q) */
      const tagButtons = document.querySelectorAll('.tag-pill[data-tag]');
      const tagInput   = document.getElementById('filter-tag-q');
      const filterForm = document.querySelector('.filter-card');

      if (tagButtons.length && tagInput && filterForm) {
        tagButtons.forEach(btn => {
          btn.addEventListener('click', function () {
            tagInput.value = btn.dataset.tag || '';
            filterForm.submit();
          });
        });
      }
    });
  </script>
</body>
</html>
