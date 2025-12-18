{{-- resources/views/profile/edit.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Campify | Profile</title>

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
      justify-content:space-between;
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

    /* Divider dropdown */
    .profile-divider{
      height:1px;
      margin:6px 8px;
      background:rgba(229,231,235,.9);
      border-radius:999px;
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

    /* ========== PROFILE HERO (ATAS) ========== */
    .profile-hero{ padding:22px 0 10px; }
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
    .profile-hero-left{ display:flex; gap:14px; align-items:flex-start; min-width:0; }

    .avatar-block{ display:flex; flex-direction:column; align-items:center; gap:6px; flex-shrink:0; }

    .avatar{
      width:64px; height:64px; border-radius:999px;
      background:#EEF2FF; border:1px solid #E5E7EB;
      display:flex; align-items:center; justify-content:center;
      color:#4C1D95; font-weight:700; font-size:1.4rem; overflow:hidden;
    }
    .avatar img{ width:100%; height:100%; object-fit:cover; display:block; }

    .btn-avatar-edit{
      border:none; border-radius:999px; padding:5px 10px;
      font-size:.78rem; font-weight:600;
      background:#FFFFFF; color:#4C1D95;
      box-shadow:0 6px 16px rgba(15,23,42,.08);
      border:1px solid #E5E7EB;
      display:inline-flex; align-items:center; gap:6px;
      cursor:pointer;
    }
    .btn-avatar-edit i{font-size:.9rem;}
    .btn-avatar-edit:hover{ background:#F5ECFF; border-color:#C4B5FD; }
    .avatar-help-text{ font-size:.72rem; color:#9CA3AF; text-align:center; max-width:140px; }

    .profile-hero-text-main{ display:flex; flex-direction:column; gap:3px; min-width:0; }
    .profile-hero-name{ font-size:1.3rem; font-weight:800; color:#111827; word-break:break-word; }
    .profile-hero-email{ font-size:.86rem; color:#4B5563; word-break:break-all; }
    .profile-hero-store{
      margin-top:4px; font-size:.8rem; color:#4C1D95;
      display:inline-flex; align-items:center; gap:6px;
      padding:4px 8px; border-radius:999px;
      background:#EEF2FF; border:1px solid rgba(129,140,248,.45);
    }
    .profile-hero-store i{ font-size:.9rem; }
    .profile-hero-badge-row{ display:flex; flex-wrap:wrap; gap:6px; margin-top:6px; }
    .profile-hero-badge{
      padding:4px 9px; border-radius:999px;
      font-size:.75rem; font-weight:600;
      background:rgba(79,70,229,.06); color:#312E81;
      border:1px solid rgba(129,140,248,.25);
      display:inline-flex; align-items:center; gap:6px;
    }
    .profile-hero-badge i{ font-size:.9rem; }
    .profile-hero-right{ text-align:right; min-width:220px; }
    .profile-hero-pill{
      display:inline-flex; align-items:center; gap:6px;
      padding:7px 11px; border-radius:999px;
      font-size:.78rem; font-weight:600;
      background:#F3F4FF; color:#4338CA; border:1px solid #E5E7FB;
    }
    .profile-hero-cta-row{ margin-top:10px; display:flex; justify-content:flex-end; gap:8px; flex-wrap:wrap; }
    .btn-outline-small{
      padding:7px 12px; border-radius:999px;
      border:1px solid #E5E7EB; background:#FFFFFF;
      font-size:.8rem; font-weight:600;
      display:inline-flex; align-items:center; gap:6px;
      cursor:pointer; text-decoration:none; color:#374151;
    }
    .btn-outline-small i{font-size:.9rem;}
    .btn-brand-small{
      padding:7px 13px; border-radius:999px;
      border:none; background:var(--brand); color:#fff;
      font-size:.8rem; font-weight:600;
      display:inline-flex; align-items:center; gap:6px;
      cursor:pointer; text-decoration:none;
      box-shadow:0 12px 26px rgba(107,67,186,.5);
    }
    .btn-brand-small i{font-size:.9rem;}

    @media (max-width:880px){
      .profile-hero-inner{ flex-direction:column; align-items:flex-start; }
      .profile-hero-right{ text-align:left; }
      .profile-hero-cta-row{ justify-content:flex-start; }
    }

    /* ========== MAIN PROFILE + SIDEBAR ========== */
    .profile-main{ padding:18px 0 32px; }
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
    @media (max-width:880px){ .settings-layout{ grid-template-columns:1fr; } }

    /* SIDEBAR */
    .settings-sidebar{
      background:#FFFFFF;
      border-radius:20px;
      border:1px solid #E5E7EB;
      box-shadow:0 16px 34px rgba(15,23,42,.06);
      padding:12px 12px 14px;
    }
    .settings-sidebar-header{
      display:flex; align-items:center; justify-content:space-between;
      margin-bottom:10px;
    }
    .settings-sidebar-title{
      font-size:.9rem; font-weight:700; color:#111827;
      display:flex; align-items:center; gap:8px;
    }
    .settings-sidebar-title i{ font-size:1rem; color:#4C1D95; }
    .settings-sidebar-tag{
      font-size:.72rem; padding:3px 7px; border-radius:999px;
      background:#EEF2FF; color:#4C1D95;
      border:1px solid rgba(129,140,248,.4);
    }
    .settings-nav{
      margin-top:4px; padding-top:4px;
      border-top:1px solid #E5E7EB;
      display:flex; flex-direction:column; gap:4px;
    }
    .settings-nav-group-label{
      font-size:.76rem; font-weight:600; color:#9CA3AF;
      margin:6px 4px 2px;
      text-transform:uppercase; letter-spacing:.04em;
    }
    .settings-nav-item{
      border-radius:12px;
      padding:7px 9px;
      display:flex; align-items:center; gap:8px;
      font-size:.82rem; color:#4B5563;
      cursor:pointer;
      transition:background .15s ease, color .15s ease, box-shadow .15s ease, transform .15s ease;
    }
    .settings-nav-item i{
      font-size:.95rem; color:#9CA3AF; flex-shrink:0;
    }
    .settings-nav-labels{ display:flex; flex-direction:column; gap:2px; min-width:0; }
    .settings-nav-label-main{ font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .settings-nav-label-sub{ font-size:.72rem; color:#9CA3AF; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .settings-nav-item.is-active{
      background:linear-gradient(135deg,#EEF2FF,#F5ECFF);
      color:#312E81;
      box-shadow:0 10px 22px rgba(79,70,229,.22);
      transform:translateY(-1px);
    }
    .settings-nav-item.is-active i{ color:#4C1D95; }
    .settings-nav-item:hover:not(.is-active){
      background:#F9FAFB; transform:translateY(-1px);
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
    .settings-sidebar-note i{ font-size:.9rem; color:#4C1D95; margin-top:2px; }

    /* CONTENT PANELS */
    .settings-content{ display:flex; flex-direction:column; gap:12px; }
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
    .settings-panel-title{ font-size:1rem; font-weight:800; color:#111827; }
    .settings-panel-sub{ font-size:.82rem; color:#6B7280; }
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
    @media (max-width:720px){ .form-grid{ grid-template-columns:1fr; } }
    .form-group{ display:flex; flex-direction:column; gap:4px; font-size:.86rem; }
    .form-group-full{ grid-column:1 / -1; }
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
    .form-help{ font-size:.75rem; color:#9CA3AF; }
    .form-error{ font-size:.75rem; color:#DC2626; margin-top:2px; }

    .form-input-hidden{ display:none; }

    .form-input-locked{
      background:#F9FAFB;
      color:#6B7280;
      cursor:not-allowed;
    }
    .form-input-locked:focus{ border-color:#E5E7EB; box-shadow:none; }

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
    .status-dot,
    .status-warning-dot{ width:8px; height:8px; border-radius:999px; }
    .status-dot{
      background:radial-gradient(circle at 30% 30%,#22C55E,#15803D);
      box-shadow:0 0 0 4px rgba(34,197,94,.4);
    }
    .status-warning-dot{
      background:radial-gradient(circle at 30% 30%,#F97316,#B45309);
      box-shadow:0 0 0 4px rgba(248,171,96,.4);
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

    /* TOGGLES (PRIVASI & NOTIF) */
    .toggle-row{
      display:flex;
      justify-content:space-between;
      align-items:flex-start;
      gap:10px;
      padding:8px 0;
      border-bottom:1px dashed #E5E7EB;
    }
    .toggle-row:last-child{ border-bottom:none; }
    .toggle-text-main{ font-size:.86rem; font-weight:600; color:#111827; }
    .toggle-text-sub{ font-size:.78rem; color:#6B7280; max-width:420px; }
    .toggle-control{ flex-shrink:0; }
    .switch{ position:relative; display:inline-block; width:42px; height:22px; }
    .switch input{ opacity:0; width:0; height:0; }
    .slider{
      position:absolute;
      cursor:pointer;
      inset:0;
      background:#E5E7EB;
      border-radius:999px;
      transition:.2s;
    }
    .slider:before{
      position:absolute;
      content:"";
      height:16px;
      width:16px;
      left:4px;
      top:3px;
      background:white;
      border-radius:50%;
      transition:.2s;
      box-shadow:0 1px 4px rgba(15,23,42,.35);
    }
    .switch input:checked + .slider{ background:#4C1D95; }
    .switch input:checked + .slider:before{ transform:translateX(18px); }

    /* DANGER PANEL */
    .settings-panel-danger{
      background:linear-gradient(135deg,#FEF2F2,#FFFFFF);
      border-radius:18px;
      border:1px solid #FECACA;
      padding:12px 14px 14px;
      box-shadow:0 12px 30px rgba(248,113,113,.18);
    }
    .danger-title{
      font-size:.95rem;
      font-weight:700;
      color:#B91C1C;
      margin-bottom:6px;
      display:flex;
      align-items:center;
      gap:6px;
    }
    .danger-title i{font-size:1rem;}
    .danger-text{ font-size:.8rem; color:#7F1D1D; margin-bottom:8px; }
    .btn-danger-outline{
      border-radius:999px;
      border:1px solid #FCA5A5;
      padding:6px 12px;
      font-size:.8rem;
      font-weight:600;
      background:#FEF2F2;
      color:#B91C1C;
      display:inline-flex;
      align-items:center;
      gap:6px;
      cursor:pointer;
    }
    .btn-danger-outline i{font-size:.9rem;}

    /* FOOTER */
    footer{ margin:28px 0 16px; }
    .footer-grid{
      display:grid;
      grid-template-columns:2fr 1.6fr 1.6fr 1.2fr;
      gap:18px;
    }
    .f-title{ font-weight:700; margin-bottom:6px; }
    .f-list{ list-style:none; padding:0; margin:0; }
    .f-list li{ margin:6px 0; font-size:.92rem; color:#4f5663; }
    .f-list a{ text-decoration:none; color:inherit; }
    .soc{ display:flex; gap:10px; margin-top:8px; }
    .soc a{
      width:34px; height:34px;
      display:grid; place-items:center;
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

    /* GENERIC MODAL */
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
    .modal-dialog{
      width:100%;
      max-width:380px;
      background:#FFFFFF;
      border-radius:22px;
      padding:14px 16px 14px;
      box-shadow:0 26px 60px rgba(15,23,42,.45);
      transform:scale(.9) translateY(6px);
      opacity:0;
      transition:transform .18s ease, opacity .18s ease;
    }
    .modal-backdrop.is-open .modal-dialog{
      transform:scale(1) translateY(0);
      opacity:1;
    }
    .modal-header{
      display:flex;
      align-items:flex-start;
      gap:10px;
    }
    .modal-header h3{
      margin:0 0 4px;
      font-size:1rem;
      font-weight:700;
      color:#111827;
    }
    .modal-header p{
      margin:0;
      font-size:.84rem;
      color:#6B7280;
    }
    .modal-icon{
      width:32px;
      height:32px;
      border-radius:999px;
      display:flex;
      align-items:center;
      justify-content:center;
      background:#FEF2F2;
      color:#DC2626;
      flex-shrink:0;
    }
    .modal-close{
      margin-left:auto;
      border:none;
      background:transparent;
      cursor:pointer;
      color:#9CA3AF;
    }
    .modal-body{ margin-top:10px; }
    .modal-warning-text{ font-size:.82rem; color:#7F1D1D; }
    .modal-footer{
      margin-top:12px;
      display:flex;
      justify-content:flex-end;
      gap:8px;
    }
    #delete-confirm{
      background:#EF4444;
      box-shadow:0 12px 26px rgba(239,68,68,.55);
    }

    /* ============================
       MODERN PAGINATION (STEPPER)
       ============================ */
    .settings-stepper{
      margin-top:10px;
      border-radius:20px;
      border:1px solid #E5E7EB;
      background:linear-gradient(145deg, rgba(249,250,255,.92), rgba(238,242,255,.85));
      box-shadow:0 16px 40px rgba(15,23,42,.06);
      padding:10px;
      backdrop-filter:blur(10px);
    }
    .stepper-head{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:10px;
      padding:2px 6px 10px;
    }
    .stepper-title{
      font-size:.86rem;
      font-weight:800;
      color:#111827;
      display:flex;
      align-items:center;
      gap:8px;
    }
    .stepper-title i{ color:#4C1D95; }
    .stepper-hint{
      font-size:.76rem;
      color:#6B7280;
      display:flex;
      align-items:center;
      gap:6px;
      white-space:nowrap;
    }
    .stepper-track{
      display:grid;
      grid-template-columns:repeat(3, minmax(0,1fr));
      gap:8px;
    }
    .step{
      position:relative;
      border-radius:16px;
      border:1px solid rgba(229,231,235,.95);
      background:rgba(255,255,255,.92);
      box-shadow:0 10px 22px rgba(15,23,42,.04);
      padding:10px 10px;
      display:flex;
      align-items:center;
      gap:10px;
      transition:transform .18s ease, box-shadow .18s ease, border-color .18s ease, background .18s ease;
      min-height:56px;
    }
    .step:hover{
      transform:translateY(-1px);
      box-shadow:0 14px 30px rgba(15,23,42,.07);
      border-color:#D1D5DB;
      background:#FFFFFF;
    }
    .step.is-active{
      border-color:rgba(196,181,253,.95);
      background:linear-gradient(135deg, rgba(238,242,255,.98), rgba(245,236,255,.98));
      box-shadow:0 16px 36px rgba(129,140,248,.22);
    }
    .step.is-active:hover{
      transform:none;
    }
    .step-badge{
      width:34px;
      height:34px;
      border-radius:999px;
      display:flex;
      align-items:center;
      justify-content:center;
      border:1px solid rgba(229,231,235,.95);
      background:rgba(249,250,251,.95);
      color:#4B5563;
      flex-shrink:0;
    }
    .step.is-active .step-badge{
      background:#FFFFFF;
      border-color:rgba(196,181,253,.9);
      color:#4C1D95;
      box-shadow:0 10px 22px rgba(107,67,186,.18);
    }
    .step-text{
      min-width:0;
      display:flex;
      flex-direction:column;
      gap:2px;
    }
    .step-label{
      font-size:.84rem;
      font-weight:700;
      color:#111827;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
      line-height:1.1;
    }
    .step-sub{
      font-size:.72rem;
      color:#6B7280;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }
    .step-chip{
      margin-left:auto;
      padding:4px 9px;
      border-radius:999px;
      font-size:.72rem;
      font-weight:700;
      background:#EEF2FF;
      border:1px solid rgba(129,140,248,.35);
      color:#4C1D95;
      flex-shrink:0;
    }
    .step:not(.is-active) .step-chip{
      background:#F3F4FF;
      border-color:#E5E7FB;
      color:#4338CA;
      opacity:.9;
    }
    .step.is-disabled{
      opacity:.6;
      pointer-events:none;
      box-shadow:none;
    }

    @media (max-width:720px){
      .stepper-track{
        grid-template-columns:1fr;
      }
      .step{
        min-height:52px;
      }
      .step-chip{
        margin-left:0;
      }
    }
  </style>
</head>
<body>
@php
  /** @var \App\Models\User $user */
  $user   = $user ?? auth()->user();
  $initial = $user ? mb_strtoupper(mb_substr($user->name ?? $user->email, 0, 1)) : 'U';
  $store  = $user ? $user->store : null;

  $emailPublic        = (bool)($user->email_public ?? false);
  $birthDatePublic    = (bool)($user->birthdate_public ?? false);
  $notifOrderEmail    = array_key_exists('notif_order_email', $user->getAttributes() ?? []) ? (bool)$user->notif_order_email : true;
  $notifMarketingEmail= (bool)($user->notif_marketing_email ?? false);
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

                <div class="profile-divider"></div>

                <a href="{{ $store ? route('seller.dashboard') : route('store.create') }}" class="profile-item">
                  <i class="bi bi-shop"></i>
                  <span>{{ $store ? 'Kelola Toko' : 'Buka Toko' }}</span>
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
    {{-- HERO PROFILE --}}
    <section class="profile-hero">
      <div class="container">
        <div class="profile-hero-inner">
          <div class="profile-hero-left">
            <div class="avatar-block">
              <div class="avatar" id="avatar-preview">
                @if(!empty($user->avatar_path))
                  <img src="{{ asset('storage/'.$user->avatar_path) }}" alt="{{ $user->name }}">
                @else
                  <span>{{ $initial }}</span>
                @endif
              </div>
              <button type="button" class="btn-avatar-edit" id="avatar-trigger">
                <i class="bi bi-camera"></i>
                <span>Ubah foto profil</span>
              </button>
              <div class="avatar-help-text">
                .jpg / .png, maks 2MB. Akan tampil di profil & transaksi.
              </div>
            </div>

            <div class="profile-hero-text-main">
              <div class="profile-hero-name">
                {{ $user->name ?? 'Pengguna Campify' }}
              </div>
              <div class="profile-hero-email">
                {{ $user->email }}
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
              <a href="{{ route('orders.index.buyer') }}" class="btn-outline-small">
                <i class="bi bi-receipt"></i>
                <span>Lihat pesanan</span>
              </a>

              @if($store)
                <a href="{{ route('seller.dashboard') }}" class="btn-brand-small">
                  <i class="bi bi-shop-window"></i>
                  <span>Kelola toko</span>
                </a>
              @else
                <a href="{{ route('store.create') }}" class="btn-brand-small">
                  <i class="bi bi-shop"></i>
                  <span>Buka toko pertama kamu</span>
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
                <span class="settings-sidebar-tag">Profile</span>
              </div>

              <div class="settings-nav">
                <div class="settings-nav-group-label">Akun</div>

                <div class="settings-nav-item is-active">
                  <i class="bi bi-person-badge"></i>
                  <div class="settings-nav-labels">
                    <span class="settings-nav-label-main">Ringkasan profil</span>
                    <span class="settings-nav-label-sub">Data utama & visibilitas publik</span>
                  </div>
                </div>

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

                <a href="{{ route('notifications.index') }}"
                   class="settings-nav-item {{ request()->routeIs('notifications.index') ? 'is-active' : '' }}">
                  <i class="bi bi-bell"></i>
                  <div class="settings-nav-labels">
                    <span class="settings-nav-label-main">Notifikasi</span>
                    <span class="settings-nav-label-sub">Atur email & info penting</span>
                  </div>
                </a>

                <a href="{{ route('security.index') }}"
                   class="settings-nav-item {{ request()->routeIs('security.index') ? 'is-active' : '' }}">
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
                  Data registrasi kamu terkumpul di sini. Lewat pengaturan privasi, kamu bisa pilih
                  mana yang mau muncul di profil publik dan mana yang tidak.
                </span>
              </div>
            </aside>

            {{-- CONTENT --}}
            <section class="settings-content">
              <form id="profile-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                @if (session('status') === 'profile-updated')
                  <div class="profile-alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Profil berhasil diperbarui.</span>
                  </div>
                @endif

                {{-- PANEL 1: INFORMASI AKUN & AVATAR --}}
                <div class="settings-panel">
                  <div class="settings-panel-header">
                    <div>
                      <div class="settings-panel-title">Informasi akun</div>
                      <div class="settings-panel-sub">
                        Semua data dasar yang kamu isi saat registrasi ditampilkan di sini.
                      </div>
                    </div>
                    <div class="settings-panel-badge">
                      <i class="bi bi-person-gear"></i>
                      <span>Identity &amp; Contact</span>
                    </div>
                  </div>

                  <div class="form-grid">
                    {{-- Nama (locked) --}}
                    <div class="form-group">
                      <label class="form-label" for="name">
                        <span>Nama lengkap</span>
                        <span class="tag">Ditampilkan ke pembeli</span>
                      </label>
                      <input
                        id="name"
                        name="name"
                        type="text"
                        class="form-input form-input-locked"
                        value="{{ old('name', $user->name) }}"
                        required
                        autocomplete="name"
                        readonly
                      >
                      <div class="form-help">
                        Dikunci di halaman ini. Gunakan tombol <b>Ubah Data</b> untuk mengganti nama.
                      </div>
                      @error('name')
                        <div class="form-error">{{ $message }}</div>
                      @enderror
                    </div>

                    {{-- Email (locked) --}}
                    <div class="form-group">
                      <label class="form-label" for="email">
                        <span>Alamat email</span>
                        <span class="tag">Dipakai untuk login</span>
                      </label>
                      <input
                        id="email"
                        name="email"
                        type="email"
                        class="form-input form-input-locked"
                        value="{{ old('email', $user->email) }}"
                        required
                        autocomplete="email"
                        readonly
                      >
                      <div class="form-help">
                        Dikunci untuk keamanan. Gunakan tombol <b>Ubah Data</b> di bawah untuk mengganti.
                      </div>
                      @error('email')
                        <div class="form-error">{{ $message }}</div>
                      @enderror
                    </div>

                    {{-- Tanggal lahir (locked) --}}
                    <div class="form-group">
                      <label class="form-label" for="birthdate">
                        <span>Tanggal lahir</span>
                        <span class="tag">Opsional</span>
                      </label>
                      <input
                        id="birthdate"
                        name="birthdate"
                        type="date"
                        class="form-input form-input-locked"
                        value="{{ old('birthdate', optional($user->birthdate)->format('Y-m-d')) }}"
                        readonly
                      >
                      <div class="form-help">
                        Dikunci di halaman ini. Ubah lewat tombol <b>Ubah Data</b> jika perlu.
                      </div>
                      @error('birthdate')
                        <div class="form-error">{{ $message }}</div>
                      @enderror
                    </div>

                    {{-- No HP (locked) --}}
                    <div class="form-group">
                      <label class="form-label" for="phone">
                        <span>No. HP / WhatsApp</span>
                        <span class="tag">Untuk kebutuhan transaksi</span>
                      </label>
                      <input
                        id="phone"
                        name="phone"
                        type="text"
                        class="form-input form-input-locked"
                        value="{{ old('phone', $user->phone ?? '') }}"
                        readonly
                      >
                      <div class="form-help">
                        Dikunci untuk mencegah penyalahgunaan. Klik <b>Ubah Data</b> untuk mengganti.
                      </div>
                      @error('phone')
                        <div class="form-error">{{ $message }}</div>
                      @enderror
                    </div>

                    {{-- Avatar input hidden --}}
                    <div class="form-group form-group-full">
                      <input
                        id="avatar-input"
                        name="avatar"
                        type="file"
                        class="form-input-hidden"
                        accept="image/*"
                      >
                      @error('avatar')
                        <div class="form-error">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="settings-panel-footer">
                    <div class="profile-status">
                      <span class="status-warning-dot"></span>
                      <span>
                        Nama, email, tanggal lahir, dan No. HP dikunci di halaman ini. Gunakan tombol
                        <b>Ubah Data</b> untuk mengubah data identitas & kontak utama.
                      </span>
                    </div>
                    <button type="button" class="btn-outline-small" id="contact-change-btn">
                      <i class="bi bi-pencil-square"></i>
                      <span>Ubah Data</span>
                    </button>
                  </div>

                  @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail)
                    @if (! $user->hasVerifiedEmail())
                      <div class="profile-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>
                          Email kamu belum terverifikasi. Cek inbox atau folder spam untuk link verifikasi,
                          supaya login dan pemulihan akun lebih aman.
                        </span>
                      </div>
                    @else
                      <div class="profile-alert">
                        <i class="bi bi-envelope-check-fill"></i>
                        <span>Email sudah terverifikasi. Akun siap dipakai transaksi.</span>
                      </div>
                    @endif
                  @endif
                </div>

                {{-- PANEL 2: PRIVASI --}}
                <div class="settings-panel">
                  <div class="settings-panel-header">
                    <div>
                      <div class="settings-panel-title">Privasi &amp; visibilitas</div>
                      <div class="settings-panel-sub">
                        Atur mana informasi yang boleh muncul di profil publik / halaman toko.
                      </div>
                    </div>
                    <div class="settings-panel-badge">
                      <i class="bi bi-eye"></i>
                      <span>Public Profile</span>
                    </div>
                  </div>

                  <div class="toggle-row">
                    <div>
                      <div class="toggle-text-main">Tampilkan email di profil publik</div>
                      <div class="toggle-text-sub">
                        Kalau aktif, email bisa terlihat di profil publik. Untuk transaksi,
                        sistem tetap bisa memakai email ini walaupun disembunyikan.
                      </div>
                    </div>
                    <div class="toggle-control">
                      <label class="switch">
                        <input type="checkbox" name="email_public" value="1" {{ $emailPublic ? 'checked' : '' }}>
                        <span class="slider"></span>
                      </label>
                    </div>
                  </div>

                  <div class="toggle-row">
                    <div>
                      <div class="toggle-text-main">Tampilkan tanggal lahir di profil publik</div>
                      <div class="toggle-text-sub">
                        Kalau aktif, tanggal lahir akan tampil di profil. Kalau tidak,
                        hanya kamu dan sistem yang bisa melihatnya.
                      </div>
                    </div>
                    <div class="toggle-control">
                      <label class="switch">
                        <input type="checkbox" name="birthdate_public" value="1" {{ $birthDatePublic ? 'checked' : '' }}>
                        <span class="slider"></span>
                      </label>
                    </div>
                  </div>

                  <div class="profile-warning">
                    <i class="bi bi-shield-exclamation"></i>
                    <span>
                      Untuk kebutuhan pengiriman dan transaksi, sebagian data (nama penerima, alamat, kontak)
                      tetap akan dibagikan ke pihak yang terkait pesanan meskipun disembunyikan dari profil publik.
                    </span>
                  </div>
                </div>

                {{-- PANEL 3: NOTIFIKASI --}}
                <div class="settings-panel">
                  <div class="settings-panel-header">
                    <div>
                      <div class="settings-panel-title">Preferensi notifikasi</div>
                      <div class="settings-panel-sub">
                        Tentukan notifikasi apa saja yang ingin kamu terima dari Campify.
                      </div>
                    </div>
                    <div class="settings-panel-badge">
                      <i class="bi bi-bell"></i>
                      <span>Notifications</span>
                    </div>
                  </div>

                  <div class="toggle-row">
                    <div>
                      <div class="toggle-text-main">Notifikasi status pesanan</div>
                      <div class="toggle-text-sub">
                        Email saat pesanan baru masuk, dibayar, dikirim, atau selesai.
                        Disarankan tetap aktif supaya kamu nggak ketinggalan update penting.
                      </div>
                    </div>
                    <div class="toggle-control">
                      <label class="switch">
                        <input type="checkbox" name="notif_order_email" value="1" {{ $notifOrderEmail ? 'checked' : '' }}>
                        <span class="slider"></span>
                      </label>
                    </div>
                  </div>

                  <div class="toggle-row">
                    <div>
                      <div class="toggle-text-main">Email info promo & highlight produk</div>
                      <div class="toggle-text-sub">
                        Berisi update fitur baru, campaign, dan highlight produk kampus terpilih.
                        Frekuensi terbatas, nggak tiap hari.
                      </div>
                    </div>
                    <div class="toggle-control">
                      <label class="switch">
                        <input type="checkbox" name="notif_marketing_email" value="1" {{ $notifMarketingEmail ? 'checked' : '' }}>
                        <span class="slider"></span>
                      </label>
                    </div>
                  </div>

                  <div class="settings-panel-footer">
                    <div class="profile-status">
                      @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <span class="status-warning-dot"></span>
                        <span>Email belum terverifikasi. Sebaiknya verifikasi dulu supaya notifikasi bisa berjalan normal.</span>
                      @else
                        <span class="status-dot"></span>
                        <span>Pengaturan profil, privasi, dan notifikasi akan disimpan bersamaan.</span>
                      @endif
                    </div>
                    <button type="submit" class="btn-primary">
                      <i class="bi bi-save"></i>
                      <span>Simpan semua pengaturan</span>
                    </button>
                  </div>
                </div>
              </form>

              {{-- ZONA BAHAYA --}}
              <div class="settings-panel-danger">
                <div class="danger-title">
                  <i class="bi bi-exclamation-octagon-fill"></i>
                  <span>Zona berbahaya</span>
                </div>
                <div class="danger-text">
                  Menghapus akun akan menghilangkan akses ke riwayat transaksi dan data yang terhubung
                  dengan profil ini. Lanjutkan hanya kalau kamu benar-benar tidak ingin menggunakan Campify lagi.
                </div>

                <form method="POST" action="{{ route('profile.destroy') }}" id="delete-account-form">
                  @csrf
                  @method('DELETE')
                  <button type="button" class="btn-danger-outline" id="delete-account-trigger">
                    <i class="bi bi-trash3"></i>
                    <span>Hapus akun secara permanen</span>
                  </button>
                </form>
              </div>

              {{-- PAGINATION (STEPPER) --}}
              <div class="settings-stepper">
                <div class="stepper-head">
                  <div class="stepper-title">
                    <i class="bi bi-ui-radios-grid"></i>
                    <span>Halaman Pengaturan</span>
                  </div>
                  <div class="stepper-hint">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Pindah cepat antar menu</span>
                  </div>
                </div>

                <div class="stepper-track">
                  <a href="{{ route('profile.edit') }}" class="step is-active" aria-current="page">
                    <div class="step-badge"><i class="bi bi-person-badge"></i></div>
                    <div class="step-text">
                      <div class="step-label">Profile</div>
                      <div class="step-sub">Data & privasi</div>
                    </div>
                    <div class="step-chip">Aktif</div>
                  </a>

                  <a href="{{ route('notifications.index') }}" class="step">
                    <div class="step-badge"><i class="bi bi-bell"></i></div>
                    <div class="step-text">
                      <div class="step-label">Notifikasi</div>
                      <div class="step-sub">Email & info penting</div>
                    </div>
                    <div class="step-chip">Next</div>
                  </a>

                  <a href="{{ route('security.index') }}" class="step">
                    <div class="step-badge"><i class="bi bi-shield-lock"></i></div>
                    <div class="step-text">
                      <div class="step-label">Keamanan</div>
                      <div class="step-sub">Login & proteksi</div>
                    </div>
                    <div class="step-chip">Next</div>
                  </a>
                </div>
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

  {{-- CONTACT CHANGE MODAL --}}
  <div class="modal-backdrop" id="contact-modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <div class="modal-icon" style="background:#EEF2FF;color:#4C1D95;">
          <i class="bi bi-shield-lock"></i>
        </div>
        <div>
          <h3>Ubah data profil & kontak utama</h3>
          <p>
            Pastikan nama, tanggal lahir, email, dan No. HP aktif. Data ini dipakai untuk identitas,
            login, notifikasi, dan pemulihan akun.
          </p>
        </div>
        <button type="button" class="modal-close" id="contact-close">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>

      <div class="modal-body">
        <div class="form-group">
          <label class="form-label" for="contact-name-modal">
            <span>Nama lengkap</span>
          </label>
          <input id="contact-name-modal" type="text" class="form-input" />
          <div class="form-help">
            Akan dipakai di pesanan dan komunikasi transaksi.
          </div>
        </div>

        <div class="form-group" style="margin-top:8px;">
          <label class="form-label" for="contact-birthdate-modal">
            <span>Tanggal lahir</span>
          </label>
          <input id="contact-birthdate-modal" type="date" class="form-input" />
          <div class="form-help">
            Opsional. Dipakai untuk personalisasi dan verifikasi dasar.
          </div>
        </div>

        <div class="form-group" style="margin-top:8px;">
          <label class="form-label" for="contact-email-modal">
            <span>Alamat email baru</span>
          </label>
          <input id="contact-email-modal" type="email" class="form-input" />
          <div class="form-help">
            Akan menggantikan email login yang sekarang.
          </div>
        </div>

        <div class="form-group" style="margin-top:8px;">
          <label class="form-label" for="contact-phone-modal">
            <span>No. HP / WhatsApp baru</span>
          </label>
          <input id="contact-phone-modal" type="text" class="form-input" />
          <div class="form-help">
            Dipakai untuk verifikasi transaksi dan pengiriman.
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-logout-cancel" id="contact-cancel">Batal</button>
        <button type="button" class="btn-primary" id="contact-save">
          <i class="bi bi-save"></i>
          <span>Simpan Perubahan</span>
        </button>
      </div>
    </div>
  </div>

  {{-- DELETE ACCOUNT MODAL --}}
  <div class="modal-backdrop" id="delete-modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <div class="modal-icon">
          <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div>
          <h3>Hapus akun secara permanen?</h3>
          <p>
            Tindakan ini tidak bisa dibatalkan. Semua data akun, riwayat transaksi,
            dan akses ke Campify akan hilang.
          </p>
        </div>
        <button type="button" class="modal-close" id="delete-close">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>

      <div class="modal-body">
        <p class="modal-warning-text">
          Kamu akan otomatis keluar dan diarahkan ke halaman utama setelah akun dihapus.
        </p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-logout-cancel" id="delete-cancel">Batal</button>
        <button type="button" class="btn-logout-confirm" id="delete-confirm">Ya, hapus akun</button>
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
            <div class="brand-sub">Where Campus Meet Creativity</div>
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
      const logoutModal   = document.getElementById('logout-modal');
      const cancel  = document.getElementById('logout-cancel');
      const confirmLogout = document.getElementById('logout-confirm');
      const logoutForm    = document.getElementById('logout-form');

      if (trigger && logoutModal && cancel && confirmLogout && logoutForm) {
        trigger.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          logoutModal.classList.add('is-open');
        });

        cancel.addEventListener('click', function () {
          logoutModal.classList.remove('is-open');
        });

        logoutModal.addEventListener('click', function (e) {
          if (e.target === logoutModal) logoutModal.classList.remove('is-open');
        });

        confirmLogout.addEventListener('click', function () {
          logoutForm.submit();
        });
      }

      /* AVATAR UPLOAD + LIVE PREVIEW */
      const avatarTrigger = document.getElementById('avatar-trigger');
      const avatarInput   = document.getElementById('avatar-input');
      const avatarPreview = document.getElementById('avatar-preview');

      if (avatarTrigger && avatarInput && avatarPreview) {
        avatarTrigger.addEventListener('click', function () {
          avatarInput.click();
        });

        avatarInput.addEventListener('change', function () {
          const file = this.files && this.files[0];
          if (!file) return;

          if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar (jpg/png).');
            this.value = '';
            return;
          }

          const maxSize = 2 * 1024 * 1024; // 2MB
          if (file.size > maxSize) {
            alert('Ukuran gambar maks 2MB.');
            this.value = '';
            return;
          }

          const reader = new FileReader();
          reader.onload = function (e) {
            avatarPreview.innerHTML = '';
            const img = document.createElement('img');
            img.src = e.target.result;
            img.alt = 'Preview avatar';
            avatarPreview.appendChild(img);
          };
          reader.readAsDataURL(file);
        });
      }

      /* CONTACT CHANGE MODAL */
      const contactBtn       = document.getElementById('contact-change-btn');
      const contactModal     = document.getElementById('contact-modal');
      const contactCancel    = document.getElementById('contact-cancel');
      const contactClose     = document.getElementById('contact-close');
      const contactSave      = document.getElementById('contact-save');

      const nameInputMain    = document.getElementById('name');
      const birthInputMain   = document.getElementById('birthdate');
      const emailInputMain   = document.getElementById('email');
      const phoneInputMain   = document.getElementById('phone');

      const nameInputModal   = document.getElementById('contact-name-modal');
      const birthInputModal  = document.getElementById('contact-birthdate-modal');
      const emailInputModal  = document.getElementById('contact-email-modal');
      const phoneInputModal  = document.getElementById('contact-phone-modal');

      const profileForm      = document.getElementById('profile-form');

      if (contactBtn && contactModal && contactCancel && contactSave &&
          nameInputMain && birthInputMain && emailInputMain && phoneInputMain &&
          nameInputModal && birthInputModal && emailInputModal && phoneInputModal &&
          profileForm) {

        const openContactModal = () => {
          nameInputModal.value  = nameInputMain.value || '';
          birthInputModal.value = birthInputMain.value || '';
          emailInputModal.value = emailInputMain.value || '';
          phoneInputModal.value = phoneInputMain.value || '';
          contactModal.classList.add('is-open');
        };

        const closeContactModal = () => contactModal.classList.remove('is-open');

        contactBtn.addEventListener('click', function (e) {
          e.preventDefault();
          openContactModal();
        });

        contactCancel.addEventListener('click', closeContactModal);
        if (contactClose) contactClose.addEventListener('click', closeContactModal);
        contactModal.addEventListener('click', function (e) {
          if (e.target === contactModal) closeContactModal();
        });

        contactSave.addEventListener('click', function () {
          const newName  = (nameInputModal.value || '').trim();
          const newBirth = (birthInputModal.value || '').trim();
          const newEmail = (emailInputModal.value || '').trim();
          const newPhone = (phoneInputModal.value || '').trim();

          if (!newName || !newEmail || !newPhone) {
            alert('Nama, email, dan No. HP tidak boleh kosong.');
            return;
          }

          nameInputMain.value    = newName;
          birthInputMain.value   = newBirth;
          emailInputMain.value   = newEmail;
          phoneInputMain.value   = newPhone;

          profileForm.submit();
        });
      }

      /* DELETE ACCOUNT POP OUT */
      const deleteTrigger = document.getElementById('delete-account-trigger');
      const deleteModal   = document.getElementById('delete-modal');
      const deleteCancel  = document.getElementById('delete-cancel');
      const deleteConfirm = document.getElementById('delete-confirm');
      const deleteClose   = document.getElementById('delete-close');
      const deleteForm    = document.getElementById('delete-account-form');

      if (deleteTrigger && deleteModal && deleteCancel && deleteConfirm && deleteForm) {
        const closeDeleteModal = () => deleteModal.classList.remove('is-open');

        deleteTrigger.addEventListener('click', function (e) {
          e.preventDefault();
          deleteModal.classList.add('is-open');
        });

        deleteCancel.addEventListener('click', closeDeleteModal);
        if (deleteClose) deleteClose.addEventListener('click', closeDeleteModal);

        deleteModal.addEventListener('click', function (e) {
          if (e.target === deleteModal) closeDeleteModal();
        });

        deleteConfirm.addEventListener('click', function () {
          deleteForm.submit();
        });
      }
    });
  </script>
</body>
</html>
