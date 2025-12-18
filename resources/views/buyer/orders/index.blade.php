{{-- resources/views/orders/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Pesanan Saya</title>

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

    /* ========== NAVBAR ========== */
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
    .icon-badge{
      position:absolute;
      top:-5px;
      right:-5px;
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

    /* ===== Campify Pagination (scoped) ===== */
.campify-pag{
  margin-top:14px;
}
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
  background:#F5ECFF;
  border-color:#C4B5FD;
  transform:translateY(-1px);
  box-shadow:0 10px 22px rgba(107,67,186,.18);
}
.campify-pag__page.is-active{
  background:#6B43BA;
  color:#fff;
  border-color:#6B43BA;
  box-shadow:0 14px 30px rgba(107,67,186,.35);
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


    /* ========== PROFILE HERO (ATAS) ========== */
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
      gap:16px;
      align-items:center;
      flex-wrap:wrap;
    }
    .profile-hero-left{
      display:flex;
      gap:14px;
      align-items:flex-start;
      min-width:0;
    }

    .avatar-block{
      display:flex;
      flex-direction:column;
      align-items:center;
      gap:6px;
      flex-shrink:0;
    }

    .avatar{
      width:64px;
      height:64px;
      border-radius:999px;
      background:#EEF2FF;
      border:1px solid #E5E7EB;
      display:flex;
      align-items:center;
      justify-content:center;
      color:#4C1D95;
      font-weight:700;
      font-size:1.4rem;
      overflow:hidden;
    }
    .avatar img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
    }

    .avatar-help-text{
      font-size:.72rem;
      color:#9CA3AF;
      text-align:center;
      max-width:140px;
    }

    .profile-hero-text-main{
      display:flex;
      flex-direction:column;
      gap:3px;
      min-width:0;
    }
    .profile-hero-name{
      font-size:1.3rem;
      font-weight:800;
      color:#111827;
      word-break:break-word;
    }
    .profile-hero-email{
      font-size:.86rem;
      color:#4B5563;
      word-break:break-all;
    }
    .profile-hero-store{
      margin-top:4px;
      font-size:.8rem;
      color:#4C1D95;
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:4px 8px;
      border-radius:999px;
      background:#EEF2FF;
      border:1px solid rgba(129,140,248,.45);
    }
    .profile-hero-store i{
      font-size:.9rem;
    }
    .profile-hero-badge-row{
      display:flex;
      flex-wrap:wrap;
      gap:6px;
      margin-top:6px;
    }
    .profile-hero-badge{
      padding:4px 9px;
      border-radius:999px;
      font-size:.75rem;
      font-weight:600;
      background:rgba(79,70,229,.06);
      color:#312E81;
      border:1px solid rgba(129,140,248,.25);
      display:inline-flex;
      align-items:center;
      gap:6px;
    }
    .profile-hero-badge i{
      font-size:.9rem;
    }
    .profile-hero-right{
      text-align:right;
      min-width:220px;
    }
    .profile-hero-pill{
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
    }
    .profile-hero-cta-row{
      margin-top:10px;
      display:flex;
      justify-content:flex-end;
      gap:8px;
      flex-wrap:wrap;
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
    .btn-brand-small{
      padding:7px 13px;
      border-radius:999px;
      border:none;
      background:var(--brand);
      color:#fff;
      font-size:.8rem;
      font-weight:600;
      display:inline-flex;
      align-items:center;
      gap:6px;
      cursor:pointer;
      text-decoration:none;
      box-shadow:0 12px 26px rgba(107,67,186,.5);
    }
    .btn-brand-small i{font-size:.9rem;}

    @media (max-width:880px){
      .profile-hero-inner{
        flex-direction:column;
        align-items:flex-start;
      }
      .profile-hero-right{
        text-align:left;
      }
      .profile-hero-cta-row{
        justify-content:flex-start;
      }
    }

    /* ========== MAIN PROFILE + SIDEBAR ========== */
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

    /* SIDEBAR */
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

    /* CONTENT PANELS */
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

    .profile-alert{
      margin-top:4px;
      font-size:.8rem;
      padding:7px 9px;
      border-radius:12px;
      border:1px solid #BBF7D0;
      background:#ECFDF3;
      color:#166534;
      display:flex;
      align-items:flex-start;
      gap:8px;
    }
    .profile-alert i{margin-top:1px;}

    .profile-warning{
      margin-top:8px;
      font-size:.8rem;
      padding:7px 9px;
      border-radius:12px;
      border:1px solid #FED7AA;
      background:#FFF7ED;
      color:#9A3412;
      display:flex;
      align-items:flex-start;
      gap:8px;
    }
    .profile-warning i{margin-top:1px;}

    .pagination-wrap{
      margin-top:14px;
      display:flex;
      justify-content:center;
    }

    /* ========== ORDERS STYLING ========== */
    .orders-summary-header{
      display:flex;
      flex-direction:column;
      gap:8px;
    }
    @media (min-width:720px){
      .orders-summary-header{
        flex-direction:row;
        justify-content:space-between;
        align-items:flex-start;
      }
    }
    .orders-summary-text{
      font-size:.78rem;
      color:#6B7280;
    }
    .orders-status-filters{
      display:flex;
      flex-wrap:wrap;
      gap:6px;
    }
    .status-filter-pill{
      border-radius:999px;
      padding:4px 10px;
      font-size:.78rem;
      border:1px solid #E5E7EB;
      background:#F9FAFB;
      color:#4B5563;
      text-decoration:none;
      display:inline-flex;
      align-items:center;
      gap:6px;
    }
    .status-filter-pill .dot{
      width:8px;
      height:8px;
      border-radius:999px;
      background:#9CA3AF;
    }
    .status-filter-pill.is-active{
      background:#6B43BA;
      border-color:#6B43BA;
      color:#ffffff;
      box-shadow:0 8px 18px rgba(107,67,186,.55);
    }
    .status-filter-pill.is-active .dot{
      background:#FACC15;
    }

    .orders-list{
      margin-top:8px;
      display:flex;
      flex-direction:column;
      gap:10px;
    }
    .order-card{
      border-radius:18px;
      border:1px solid #E5E7EB;
      background:#fff;
      box-shadow:0 14px 28px rgba(15,23,42,.06);
      padding:10px 12px;
      display:flex;
      flex-direction:column;
      gap:6px;
    }
    .order-card-top{
      display:flex;
      justify-content:space-between;
      gap:10px;
      align-items:flex-start;
    }
    .order-code-box{
      border-radius:12px;
      background:#F9FAFB;
      border:1px solid #E5E7EB;
      padding:6px 8px;
    }
    .order-code-main{
      font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
      font-size:.78rem;
      font-weight:600;
      color:#111827;
    }
    .order-code-sub{
      font-size:.7rem;
      color:#9CA3AF;
    }
    .order-top-meta{
      display:flex;
      flex-direction:column;
      gap:2px;
      font-size:.76rem;
    }
    .order-store-text{
      font-size:.8rem;
      color:#4B5563;
    }
    .order-date-text{
      font-size:.72rem;
      color:#9CA3AF;
    }

    .order-status-pill{
      border-radius:999px;
      padding:4px 9px;
      font-size:.72rem;
      font-weight:600;
      display:inline-flex;
      align-items:center;
      gap:6px;
      border:1px solid #E5E7EB;
    }
    .order-status-pill .dot{
      width:7px;
      height:7px;
      border-radius:999px;
      background:#9CA3AF;
    }
    .order-status-pending{
      background:#FFFBEB;
      border-color:#FCD34D;
      color:#92400E;
    }
    .order-status-pending .dot{background:#FBBF24;}
    .order-status-paid,
    .order-status-completed{
      background:#ECFDF3;
      border-color:#BBF7D0;
      color:#166534;
    }
    .order-status-paid .dot,
    .order-status-completed .dot{background:#22C55E;}
    .order-status-processing,
    .order-status-shipping{
      background:#EFF6FF;
      border-color:#BFDBFE;
      color:#1D4ED8;
    }
    .order-status-processing .dot,
    .order-status-shipping .dot{background:#3B82F6;}
    .order-status-cancelled{
      background:#FEF2F2;
      border-color:#FCA5A5;
      color:#B91C1C;
    }
    .order-status-cancelled .dot{background:#EF4444;}

    .order-middle{
      display:flex;
      justify-content:space-between;
      align-items:flex-start;
      gap:10px;
      border-top:1px solid #EDF2F7;
      padding-top:6px;
    }
    .order-product-block{
      max-width:65%;
    }
    .order-product-title{
      font-size:.86rem;
      font-weight:600;
      color:#111827;
      margin-bottom:2px;
    }
    .order-product-sub{
      font-size:.74rem;
      color:#6B7280;
    }
    .order-total{
      font-size:.8rem;
      color:#6B7280;
      text-align:right;
    }
    .order-total strong{
      display:block;
      font-size:.92rem;
      color:#521276;
    }

    .order-bottom{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:10px;
      border-top:1px solid #EDF2F7;
      padding-top:6px;
    }
    .order-bottom-text{
      font-size:.74rem;
      color:#6B7280;
    }
    .order-actions{
      display:flex;
      flex-wrap:wrap;
      gap:6px;
      justify-content:flex-end;
    }
    .btn-order-secondary{
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#FFFFFF;
      padding:5px 10px;
      font-size:.78rem;
      font-weight:500;
      color:#374151;
      text-decoration:none;
      display:inline-flex;
      align-items:center;
      gap:6px;
      cursor:pointer;
    }
    .btn-order-secondary:hover{
      background:#F9FAFB;
    }
    .btn-order-primary{
      border-radius:999px;
      border:none;
      background:#6B43BA;
      color:#fff;
      padding:5px 11px;
      font-size:.78rem;
      font-weight:600;
      display:inline-flex;
      align-items:center;
      gap:6px;
      cursor:pointer;
      box-shadow:0 10px 24px rgba(107,67,186,.5);
    }
    .btn-order-primary:hover{
      filter:brightness(1.05);
    }

    .orders-empty{
      border-radius:20px;
      border:1px dashed #E5E7EB;
      background:#F9FAFB;
      padding:18px 16px;
      text-align:center;
    }
    .orders-empty-icon{
      width:42px;
      height:42px;
      border-radius:999px;
      margin:0 auto 8px;
      display:flex;
      align-items:center;
      justify-content:center;
      background:#EEF2FF;
      color:#4C1D95;
      font-size:1.2rem;
    }
    .orders-empty-title{
      font-size:.95rem;
      font-weight:700;
      color:#111827;
      margin-bottom:4px;
    }
    .orders-empty-text{
      font-size:.8rem;
      color:#6B7280;
      margin-bottom:8px;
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
      .footer-grid{grid-template-columns:1fr 1fr;}
    }
    @media (max-width:640px){
      .nav-wrap{gap:12px;}
      .nav-links{display:none;}
      .footer-grid{grid-template-columns:1fr;}
      .copyright{flex-direction:column;gap:6px;}
      .order-middle{
        flex-direction:column;
        align-items:flex-start;
      }
      .order-product-block{max-width:100%;}
      .order-total{text-align:left;}
    }
  </style>
</head>
<body>
@php
  /** @var \App\Models\User $userAuth */
  $userAuth = auth()->user();
  $initial  = $userAuth ? mb_strtoupper(mb_substr($userAuth->name ?? $userAuth->email, 0, 1)) : 'U';
  $store    = $userAuth ? $userAuth->store : null;

  /** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\Order[] $orders */
  $statusParam = request('status','all');

  $statusOptions = [
      'all'        => 'Semua',
      'pending'    => 'Menunggu bayar',
      'paid'       => 'Sudah dibayar',
      'processing' => 'Diproses',
      'shipping'   => 'Dikirim',
      'completed'  => 'Selesai',
      'cancelled'  => 'Dibatalkan',
  ];

  $total = $orders->total();
  $from  = $orders->firstItem() ?? 0;
  $to    = $orders->lastItem() ?? 0;

  // aman walau controller nggak kirim $cartCount
  $cartCount = isset($cartCount) ? $cartCount : 0;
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
    {{-- HERO PROFILE (mirip profil, tanpa tombol "Lihat pesanan") --}}
    <section class="profile-hero">
      <div class="container">
        <div class="profile-hero-inner">
          <div class="profile-hero-left">
            <div class="avatar-block">
              <div class="avatar">
                @if(!empty($userAuth->avatar_path ?? null))
                  <img src="{{ asset('storage/'.$userAuth->avatar_path) }}" alt="{{ $userAuth->name }}">
                @elseif(!empty($userAuth->profile_photo_path ?? null))
                  <img src="{{ asset('storage/'.$userAuth->profile_photo_path) }}" alt="{{ $userAuth->name }}">
                @elseif(!empty($userAuth->profile_photo_url ?? null))
                  <img src="{{ $userAuth->profile_photo_url }}" alt="{{ $userAuth->name }}">
                @else
                  <span>{{ $initial }}</span>
                @endif
              </div>
              <div class="avatar-help-text">
                Akun ini dipakai untuk profil & transaksi di Campify.
              </div>
            </div>

            <div class="profile-hero-text-main">
              <div class="profile-hero-name">
                {{ $userAuth->name ?? 'Pengguna Campify' }}
              </div>
              <div class="profile-hero-email">
                {{ $userAuth->email }}
              </div>

              @if($store)
                <div class="profile-hero-store">
                  <i class="bi bi-shop"></i>
                  <span>{{ $store->name }}</span>
                </div>
              @endif

              <div class="profile-hero-badge-row">
                <div class="profile-hero-badge">
                  <i class="bi bi-mortarboard"></i>
                  <span>Akun buat ekosistem kampus.</span>
                </div>
                <div class="profile-hero-badge">
                  <i class="bi bi-check-circle"></i>
                  <span>Jejak transaksi & toko di satu tempat.</span>
                </div>
              </div>
            </div>
          </div>

          <div class="profile-hero-right">
            <div class="profile-hero-pill">
              <i class="bi bi-shield-check"></i>
              <span>Data akun aman, kamu yang atur visibilitas.</span>
            </div>
            <div class="profile-hero-cta-row">
              @if($store)
                <a href="{{ route('seller.dashboard') }}" class="btn-brand-small">
                  <i class="bi bi-shop-window"></i>
                  <span>Kelola toko</span>
                </a>
              @else
                <a href="{{ route('store.create') }}" class="btn-brand-small">
                  <i class="bi bi-shop"></i>
                  <span>Buka toko</span>
                </a>
              @endif
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- MAIN PROFILE + SIDEBAR --}}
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
                <span class="settings-sidebar-tag">Orders</span>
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

                <div class="settings-nav-item is-active">
                  <i class="bi bi-bag-check"></i>
                  <div class="settings-nav-labels">
                    <span class="settings-nav-label-main">Pesanan saya</span>
                    <span class="settings-nav-label-sub">Riwayat & status pesanan</span>
                  </div>
                </div>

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

                <a href="{{ route('profile.edit') }}#notif" class="settings-nav-item">
                  <i class="bi bi-bell"></i>
                  <div class="settings-nav-labels">
                    <span class="settings-nav-label-main">Notifikasi</span>
                    <span class="settings-nav-label-sub">Atur email & info penting</span>
                  </div>
                </a>

                <div class="settings-nav-item">
                  <i class="bi bi-shield-lock"></i>
                  <div class="settings-nav-labels">
                    <span class="settings-nav-label-main">Keamanan & login</span>
                    <span class="settings-nav-label-sub">Pengaturan lanjutan (coming soon)</span>
                  </div>
                </div>
              </div>

              <div class="settings-sidebar-note">
                <i class="bi bi-lightbulb"></i>
                <span>
                  Pesananmu dari berbagai toko di Campify dikumpulkan di halaman ini. Gunakan filter status
                  untuk fokus ke pesanan yang lagi penting.
                </span>
              </div>
            </aside>

            {{-- CONTENT: PESANAN SAYA --}}
            <section class="settings-content">

              {{-- FLASH MESSAGE --}}
              @if (session('success'))
                <div class="profile-alert">
                  <i class="bi bi-check-circle-fill"></i>
                  <span>{{ session('success') }}</span>
                </div>
              @endif

              @if (session('error'))
                <div class="profile-warning">
                  <i class="bi bi-exclamation-triangle-fill"></i>
                  <span>{{ session('error') }}</span>
                </div>
              @endif

              {{-- PANEL: HEADER + FILTER STATUS --}}
              <div class="settings-panel">
                <div class="settings-panel-header">
                  <div>
                    <div class="settings-panel-title">Pesanan saya</div>
                    <div class="settings-panel-sub">
                      Lihat semua pesanan, cek status pembayaran, dan akses detail produk dalam satu tampilan.
                    </div>
                  </div>
                  <div class="settings-panel-badge">
                    <i class="bi bi-bag-check"></i>
                    <span>Order History</span>
                  </div>
                </div>

                <div class="orders-summary-header">
                  <div class="orders-summary-text">
                    Menampilkan {{ $from }}–{{ $to }} dari {{ $total }} pesanan.
                  </div>

                  <div class="orders-status-filters">
                    @foreach($statusOptions as $key => $label)
                      @php
                        $isActive = $statusParam === $key;
                        $baseQuery = request()->except('page','status');
                        $query = $baseQuery;
                        if ($key === 'all') {
                          unset($query['status']);
                        } else {
                          $query['status'] = $key;
                        }
                        $url = route('orders.index.buyer', $query);
                      @endphp
                      <a href="{{ $url }}"
                         class="status-filter-pill {{ $isActive ? 'is-active' : '' }}">
                        <span class="dot"></span>
                        <span>{{ $label }}</span>
                      </a>
                    @endforeach
                  </div>
                </div>
              </div>

              {{-- LIST / EMPTY STATE --}}
              @if($orders->isEmpty())
                <div class="orders-empty">
                  <div class="orders-empty-icon">
                    <i class="bi bi-bag"></i>
                  </div>
                  <div class="orders-empty-title">Belum ada pesanan</div>
                  <div class="orders-empty-text">
                    Semua pesanan yang kamu buat di Campify akan muncul di sini. Coba jelajahi katalog produk kampus dulu.
                  </div>
                  <a href="{{ route('shop.index') }}" class="btn-order-primary">
                    <i class="bi bi-shop"></i>
                    <span>Mulai belanja</span>
                  </a>
                </div>
              @else
                <div class="settings-panel">
                  <div class="orders-list">
                    @foreach($orders as $order)
                      @php
                        $status = $order->status;
                        $statusLabel = strtoupper($status);
                        $statusText = 'Status tidak dikenal';
                        $statusClass = 'order-status-pill';

                        switch ($status) {
                          case 'pending':
                            $statusText  = 'Menunggu pembayaran';
                            $statusClass .= ' order-status-pending';
                            break;
                          case 'paid':
                            $statusText  = 'Sudah dibayar, menunggu proses seller';
                            $statusClass .= ' order-status-paid';
                            break;
                          case 'processing':
                            $statusText  = 'Seller sedang menyiapkan pesanan';
                            $statusClass .= ' order-status-processing';
                            break;
                          case 'shipping':
                            $statusText  = 'Pesanan sedang dikirim ke alamatmu';
                            $statusClass .= ' order-status-shipping';
                            break;
                          case 'completed':
                            $statusText  = 'Pesanan selesai';
                            $statusClass .= ' order-status-completed';
                            break;
                          case 'cancelled':
                            $statusText  = 'Pesanan dibatalkan';
                            $statusClass .= ' order-status-cancelled';
                            break;
                        }

                        $items      = $order->items ?? collect();
                        $itemsCount = $items->sum('qty');

                        $storeNames = $items
                          ->map(function ($it) {
                              return optional(optional($it->product)->store)->name;
                          })
                          ->filter()
                          ->unique()
                          ->values()
                          ->all();

                        $storeText = 'Toko mahasiswa';
                        if (count($storeNames) === 1) {
                          $storeText = $storeNames[0];
                        } elseif (count($storeNames) > 1) {
                          $storeText = $storeNames[0].' + '.(count($storeNames) - 1).' toko lain';
                        }

                        $firstItem = $items->first();
                        $productName = $firstItem && $firstItem->product
                          ? $firstItem->product->name
                          : 'Produk di pesanan ini';

                        $lastTrx = $order->transactions->sortByDesc('created_at')->first();
                      @endphp

                      <div class="order-card">
                        {{-- Top --}}
                        <div class="order-card-top">
                          <div style="display:flex;gap:10px;align-items:flex-start;">
                            <div class="order-code-box">
                              <div class="order-code-main">{{ $order->code }}</div>
                              <div class="order-code-sub">#{{ $order->id }}</div>
                            </div>
                            <div class="order-top-meta">
                              <div class="order-store-text">{{ $storeText }}</div>
                              <div class="order-date-text">
                                {{ $order->created_at->format('d M Y, H:i') }}
                              </div>
                            </div>
                          </div>

                          <div style="display:flex;flex-direction:column;gap:4px;align-items:flex-end;">
                            <span class="{{ $statusClass }}">
                              <span class="dot"></span>
                              <span>{{ $statusLabel }}</span>
                            </span>
                            @if($lastTrx)
                              <span style="font-size:.7rem;color:#6B7280;">
                                {{ ucfirst($lastTrx->status) }}
                                · Rp {{ number_format($lastTrx->amount,0,',','.') }}
                              </span>
                            @endif
                          </div>
                        </div>

                        {{-- Middle --}}
                        <div class="order-middle">
                          <div class="order-product-block">

                            {{-- FOTO PRODUK (update baru) --}}
                            @if($firstItem && $firstItem->product)
                              <div style="width:60px;height:60px;border-radius:12px;overflow:hidden;margin-bottom:6px;box-shadow:0 4px 10px rgba(0,0,0,.08);">
                                <img 
                                  src="{{ $firstItem->product->image_url }}" 
                                  alt="{{ $productName }}" 
                                  style="width:100%;height:100%;object-fit:cover;">
                              </div>
                            @endif
                            {{-- END FOTO --}}

                            <div class="order-product-title">
                              {{ \Illuminate\Support\Str::limit($productName, 60) }}
                            </div>

                            <div class="order-product-sub">
                              @if($itemsCount > 1)
                                {{ $itemsCount }} item ({{ $firstItem->qty }}x pertama + item lain)
                              @elseif($itemsCount === 1)
                                {{ $itemsCount }} item
                              @else
                                Tidak ada item tercatat.
                              @endif
                            </div>
                          </div>

                          <div class="order-total">
                            <span>Total bayar</span>
                            <strong>Rp {{ number_format($order->total_price,0,',','.') }}</strong>
                          </div>
                        </div>


                        {{-- Bottom --}}
                        <div class="order-bottom">
                          <div class="order-bottom-text">
                            {{ $statusText }}
                          </div>
                          <div class="order-actions">
                            <a href="{{ route('orders.show.buyer', $order) }}" class="btn-order-secondary">
                              <i class="bi bi-eye"></i>
                              <span>Lihat detail</span>
                            </a>

                            @if($order->status === 'pending')
                              <a href="{{ route('checkout.payment', $order) }}" class="btn-order-primary">
                                <i class="bi bi-credit-card"></i>
                                <span>Bayar</span>
                              </a>
                            @endif

                          </div>
                        </div>
                      </div>
                    @endforeach
                  </div>

                  <div class="pagination-wrap">
                    {{ $orders->onEachSide(1)->links() }}
                  </div>
                </div>
              @endif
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
