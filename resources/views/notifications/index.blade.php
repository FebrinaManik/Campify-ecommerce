{{-- resources/views/notifications/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Campify | Notifikasi</title>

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

    /* NAVBAR RINGKAS */
    .nav{
      position:sticky;
      top:0;
      z-index:20;
      background:#fff;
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
    }
    .brand img{height:46px;}
    .brand-title{
      font-weight:800;
      color:var(--brand);
      font-size:1.25rem;
      line-height:1;
    }
    .brand-sub{
      font-weight:600;
      color:var(--brand-2);
      font-size:.78rem;
    }
    .nav-spacer{flex:1;}
    .nav-icons{display:flex;align-items:center;gap:10px;}
    .icon-btn{
      width:36px;height:36px;border-radius:50%;
      display:grid;place-items:center;
      border:1.4px solid var(--line);
      background:#fff;color:#374151;
      text-decoration:none;
      box-shadow:0 6px 16px rgba(15,23,42,.05);
      position:relative;
    }

    /* HEADER */
    .page-header{
      padding:22px 0 10px;
    }
    .page-header-inner{
      border-radius:26px;
      padding:16px 18px;
      background:linear-gradient(135deg,#ECFEFF 0%,#F9FAFF 40%,#FFFFFF 100%);
      border:1px solid rgba(209,213,219,.9);
      box-shadow:0 18px 40px rgba(148,163,184,.35);
      display:flex;
      justify-content:space-between;
      align-items:flex-start;
      gap:14px;
      flex-wrap:wrap;
    }
    .page-title{
      font-size:1.3rem;
      font-weight:800;
      margin-bottom:4px;
    }
    .page-sub{
      font-size:.86rem;
      color:#6B7280;
    }
    .notif-summary{
      display:flex;
      align-items:center;
      gap:8px;
      font-size:.84rem;
      padding:6px 10px;
      border-radius:999px;
      background:#F3F4FF;
      color:#4338CA;
      border:1px solid #E5E7FB;
    }
    .notif-summary i{font-size:.95rem;}

    .btn-small-outline{
      border-radius:999px;
      border:1px solid #E5E7EB;
      background:#FFFFFF;
      padding:6px 12px;
      font-size:.8rem;
      font-weight:600;
      display:inline-flex;
      align-items:center;
      gap:6px;
      cursor:pointer;
    }
    .btn-small-outline i{font-size:.9rem;}
    .btn-small-outline-danger{
      border-color:#FCA5A5;
      color:#B91C1C;
      background:#FEF2F2;
    }

    /* LIST NOTIF */
    .page-main{padding:14px 0 30px;}
    .notif-shell{
      border-radius:26px;
      background:linear-gradient(145deg,#F9FAFF 0%,#FFFFFF 45%,#EEF2FF 100%);
      box-shadow:0 20px 48px rgba(15,23,42,.08);
      padding:14px 16px 18px;
    }
    .notif-list{
      display:flex;
      flex-direction:column;
      gap:8px;
    }
    .notif-item{
      background:#FFFFFF;
      border-radius:18px;
      border:1px solid #E5E7EB;
      padding:10px 12px;
      display:flex;
      gap:10px;
      box-shadow:0 12px 30px rgba(15,23,42,.06);
      position:relative;
    }
    .notif-icon{
      width:34px;height:34px;border-radius:999px;
      display:grid;place-items:center;
      background:#EEF2FF;
      color:#4C1D95;
      flex-shrink:0;
    }
    .notif-body{
      flex:1;
      min-width:0;
    }
    .notif-title-row{
      display:flex;
      justify-content:space-between;
      gap:8px;
      align-items:flex-start;
    }
    .notif-title{
      font-size:.9rem;
      font-weight:600;
    }
    .notif-time{
      font-size:.75rem;
      color:#9CA3AF;
      white-space:nowrap;
    }
    .notif-text{
      margin-top:2px;
      font-size:.82rem;
      color:#4B5563;
    }
    .notif-meta{
      margin-top:4px;
      font-size:.75rem;
      color:#6B7280;
    }
    .notif-unread-dot{
      position:absolute;
      top:10px;
      left:6px;
      width:8px;height:8px;border-radius:999px;
      background:#22c55e;
      box-shadow:0 0 0 4px rgba(34,197,94,.25);
    }
    .notif-empty{
      font-size:.86rem;
      color:#6B7280;
      text-align:center;
      padding:18px 8px;
    }

    /* STATUS ALERT */
    .status-alert{
      margin-bottom:10px;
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
    .status-alert i{margin-top:1px;}

    .pagination-wrap{
      margin-top:14px;
      display:flex;
      justify-content:center;
    }

    @media (max-width:640px){
      .nav-wrap{gap:12px;}
    }
  </style>
</head>
<body>

@php
    // Fallback: kalau controller nggak kirim $unreadCount, hitung dari user.
    $unreadCount = isset($unreadCount)
        ? (int) $unreadCount
        : (auth()->check() ? auth()->user()->unreadNotifications()->count() : 0);

    // Fallback backUrl: kalau controller nggak kirim, balikin ke katalog.
    $backUrl = $backUrl ?? route('catalog.user');
@endphp

  {{-- NAVBAR SINGKAT --}}
  <header class="nav">
    <div class="container nav-wrap">
      <a href="{{ route('catalog.user') }}" class="brand">
        <img src="{{ asset('images/Logo kotak.png') }}" alt="Campify">
        <div>
          <div class="brand-title">Campify</div>
          <div class="brand-sub">Where Campus Meets Creativity</div>
        </div>
      </a>

      <div class="nav-spacer"></div>

      <div class="nav-icons">
        {{-- Home / Katalog --}}
        <a class="icon-btn" href="{{ route('catalog.user') }}">
          <i class="bi bi-house-door"></i>
        </a>

        {{-- Notifikasi (aktif di halaman ini) --}}
        <a class="icon-btn" href="{{ route('notifications.index') }}">
          <i class="bi bi-bell-fill"></i>
          @if($unreadCount > 0)
            <span style="
              position:absolute;
              top:4px;right:4px;
              width:9px;height:9px;border-radius:999px;
              background:var(--danger);
              box-shadow:0 0 0 4px rgba(248,113,113,.35);
            "></span>
          @endif
        </a>
      </div>
    </div>
  </header>

  <main>
    {{-- HEADER --}}
    <section class="page-header">
      <div class="container">
        <div class="page-header-inner">
          <div>
            <div class="page-title">Notifikasi</div>
            <div class="page-sub">
              Semua update penting terkait pesanan, toko, dan akun kamu muncul di sini.
            </div>

            {{-- Tombol kembali ke halaman sebelumnya (menggunakan $backUrl dari controller) --}}
            <div style="margin-top:10px;">
              <a href="{{ $backUrl }}" class="btn-small-outline">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
              </a>
            </div>
          </div>

          <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px;min-width:0;">
            <div class="notif-summary">
              <i class="bi bi-bell"></i>
              <span>{{ $unreadCount }} notifikasi belum dibaca</span>
            </div>

            @if($unreadCount > 0)
              <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                <button type="submit" class="btn-small-outline btn-small-outline-danger">
                  <i class="bi bi-check2-all"></i>
                  <span>Tandai semua sudah dibaca</span>
                </button>
              </form>
            @endif
          </div>
        </div>
      </div>
    </section>

    {{-- LIST NOTIF --}}
    <section class="page-main">
      <div class="container">
        <div class="notif-shell">

          @if(session('status') === 'notifications-read' || session('success'))
            <div class="status-alert">
              <i class="bi bi-check-circle-fill"></i>
              <span>{{ session('success') ?? 'Semua notifikasi berhasil ditandai sudah dibaca.' }}</span>
            </div>
          @endif

          @if($notifications->isEmpty())
            <div class="notif-empty">
              Belum ada notifikasi. Nanti kalau ada pesanan atau update penting, bakal muncul di sini.
            </div>
          @else
            <div class="notif-list">
              @foreach($notifications as $notification)
                @php
                  $isUnread = is_null($notification->read_at);
                  $data     = $notification->data ?? [];
                  $title    = $data['title'] ?? 'Notifikasi';
                  $message  = $data['message'] ?? ($data['body'] ?? '');
                  $meta     = $data['meta'] ?? null;
                @endphp

                <article class="notif-item">
                  @if($isUnread)
                    <span class="notif-unread-dot"></span>
                  @endif

                  <div class="notif-icon">
                    <i class="{{ $data['icon'] ?? 'bi bi-info-circle' }}"></i>
                  </div>

                  <div class="notif-body">
                    <div class="notif-title-row">
                      <div class="notif-title">{{ $title }}</div>
                      <div class="notif-time">
                        {{ $notification->created_at->diffForHumans() }}
                      </div>
                    </div>

                    @if($message)
                      <div class="notif-text">
                        {{ $message }}
                      </div>
                    @endif

                    @if($meta)
                      <div class="notif-meta">
                        {{ $meta }}
                      </div>
                    @endif
                  </div>
                </article>
              @endforeach
            </div>

            <div class="pagination-wrap">
              {{ $notifications->onEachSide(1)->links() }}
            </div>
          @endif
        </div>
      </div>
    </section>
  </main>
</body>
</html>
