{{-- resources/views/seller/products/create.blade.php --}} 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Campify Seller | Tambah Produk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        :root{
            --brand:#8B1874;
            --brand-soft:#FDE7F7;
            --brand-dark:#5B0C4D;
            --sidebar-bg:#ffffff;
            --sidebar-active:#F7D4F2;
            --sidebar-hover:#F4F4FF;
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

        /* TOPBAR */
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

        /* PROFILE DROPDOWN */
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
            top:calc(100% + 8px);
            min-width:190px;
            background:#ffffff;
            border-radius:18px;
            box-shadow:0 18px 40px rgba(15,23,42,.14);
            padding:6px 0;
            font-size:.85rem;
            z-index:50;
            overflow:hidden;
        }
        .dropdown-item{
            display:flex;
            align-items:center;
            gap:8px;
            width:100%;
            padding:8px 14px;
            border:none;
            background:transparent;
            font-family:inherit;
            font-size:.85rem;
            color:#111827;
            text-align:left;
            text-decoration:none;
            cursor:pointer;
            border-radius:0;
        }
        .dropdown-item i{font-size:1rem;}
        .dropdown-item:hover{
            background:#F4F4FF;
            box-shadow:0 6px 18px rgba(15,23,42,.10);
        }
        .dropdown-separator{
            height:1px;
            background:#E5E7EB;
            margin:4px 0;
        }
        .dropdown-logout{
            color:#B91C1C;
        }
        .dropdown-logout i{
            color:#DC2626;
        }
        .dropdown-item.dropdown-logout:hover{
            background:#DC2626;
            color:#ffffff;
            box-shadow:0 10px 26px rgba(220,38,38,.45);
        }
        .dropdown-item.dropdown-logout:hover i{
            color:#ffffff;
        }

        /* LAYOUT */
        .seller-main{
            display:flex;
            flex:1;
            padding:24px 24px 32px;
            gap:24px;
        }
        .seller-sidebar{
            width:230px;
            background:var(--sidebar-bg);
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
        .sidebar-link i{font-size:1.1rem;}
        .sidebar-link:hover{
            background:var(--sidebar-hover);
            transform:translateY(-1px);
        }
        .sidebar-link.active{
            background:var(--sidebar-active);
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

        /* FORM LAYOUT */
        .alert-error{
            margin-top:10px;
            padding:10px 12px;
            border-radius:14px;
            background:#FEF2F2;
            color:#B91C1C;
            font-size:.82rem;
        }
        .alert-error ul{
            margin-left:18px;
            margin-top:4px;
        }

        .product-form-layout{
            display:grid;
            grid-template-columns:minmax(0,2.1fr) minmax(0,1.4fr);
            gap:18px;
            margin-top:16px;
            align-items:flex-start;
        }
        .card{
            background:#ffffff;
            border-radius:22px;
            box-shadow:0 16px 32px rgba(15,23,42,.06);
            padding:14px 16px 16px;
        }
        .card-title{
            font-size:.95rem;
            font-weight:700;
            color:#111827;
            margin-bottom:8px;
        }

        .form-grid{
            display:flex;
            flex-direction:column;
            gap:10px;
        }
        .form-group label{
            display:block;
            font-size:.8rem;
            font-weight:600;
            color:#4B5563;
            margin-bottom:4px;
        }
        .form-group input,
        .form-group textarea,
        .form-group select{
            width:100%;
            border-radius:12px;
            border:1px solid #E5E7EB;
            padding:8px 11px;
            font-family:inherit;
            font-size:.85rem;
            outline:none;
        }
        .form-group textarea{
            resize:vertical;
            min-height:90px;
        }
        .form-two-col{
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:10px;
        }
        .status-toggle{
            display:flex;
            gap:10px;
            font-size:.8rem;
        }
        .status-toggle label{
            display:flex;
            align-items:center;
            gap:6px;
            cursor:pointer;
        }
        .field-error{
            margin-top:4px;
            font-size:.75rem;
            color:#DC2626;
        }

        /* FOTO BARANG CARD */
        .photo-wrap{
            display:flex;
            flex-direction:column;
            gap:10px;
        }
        .photo-preview-box{
            border-radius:18px;
            background:#F9FAFB;
            padding:12px;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:8px;
        }
        .photo-circle{
            width:150px;
            height:150px;
            border-radius:18px;
            background:#E5E7EB;
            display:grid;
            place-items:center;
            overflow:hidden;
        }
        .photo-circle img{
            width:100%;
            height:100%;
            object-fit:cover;
            display:block;
        }
        .photo-placeholder{
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:4px;
            color:#9CA3AF;
            font-size:.8rem;
        }
        .photo-placeholder i{
            font-size:1.5rem;
        }

        .upload-button{
            display:inline-flex;
            align-items:center;
            gap:6px;
            border-radius:999px;
            border:1px dashed #D1D5DB;
            padding:6px 12px;
            font-size:.8rem;
            cursor:pointer;
            background:#ffffff;
        }
        .upload-button i{
            font-size:.95rem;
        }
        .photo-hint{
            font-size:.75rem;
            color:#9CA3AF;
        }

        .form-actions{
            margin-top:18px;
            display:flex;
            gap:10px;
        }
        .btn-primary{
            border:none;
            border-radius:999px;
            background:var(--brand);
            color:#ffffff;
            font-size:.85rem;
            font-weight:600;
            padding:9px 18px;
            display:inline-flex;
            align-items:center;
            gap:8px;
            cursor:pointer;
            box-shadow:0 10px 26px rgba(139,24,116,.4);
        }
        .btn-secondary{
            border-radius:999px;
            border:1px solid #D1D5DB;
            background:#ffffff;
            padding:8px 16px;
            font-size:.85rem;
            cursor:pointer;
            display:inline-flex;
            align-items:center;
            gap:6px;
        }

        /* KATEGORI CARD STYLE (3 KATEGORI) */
        .category-label-row{
            display:flex;
            justify-content:space-between;
            align-items:baseline;
            gap:8px;
            margin-bottom:4px;
        }
        .category-label-hint{
            font-size:.72rem;
            color:#9CA3AF;
            font-weight:400;
        }
        .category-list{
            display:flex;
            flex-wrap:wrap;
            gap:10px;
        }
        .category-card{
            flex:1 1 0;
            min-width:180px;
            border-radius:18px;
            border:none;
            padding:10px 12px;
            display:flex;
            align-items:center;
            gap:10px;
            cursor:pointer;
            text-align:left;
            color:#ffffff;
            box-shadow:0 10px 22px rgba(15,23,42,.10);
            transition:transform .12s ease, box-shadow .12s ease, filter .12s ease, opacity .12s ease;
            background:linear-gradient(135deg,#FACC15,#F97316); /* default: kuning */
        }
        .category-card-2{
            background:linear-gradient(135deg,#22C55E,#16A34A); /* hijau */
        }
        .category-card-3{
            background:linear-gradient(135deg,#8B5CF6,#6D28D9); /* ungu */
        }
        .category-card .category-icon{
            width:46px;
            height:46px;
            border-radius:999px;
            background:rgba(255,255,255,.18);
            display:grid;
            place-items:center;
            font-size:1.4rem;
        }
        .category-card .category-name{
            font-size:.9rem;
            font-weight:700;
            line-height:1.2;
        }
        .category-card .category-desc{
            font-size:.72rem;
            opacity:.92;
        }
        .category-card:not(.is-selected){
            opacity:.85;
            filter:saturate(.9);
        }
        .category-card.is-selected{
            box-shadow:0 16px 28px rgba(15,23,42,.30);
            transform:translateY(-2px);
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
            .product-form-layout{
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
        @media (max-width:640px){
            .category-card{
                min-width:100%;
            }
            .category-label-row{
                flex-direction:column;
                align-items:flex-start;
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
                    <div class="topbar-brand-sub">Where Campus Meet Creativity</div>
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

        {{-- CONTENT --}}
        <section class="seller-content">
            @php
                $store = auth()->user()->store ?? null;
            @endphp

            <div class="content-header">
                <div>
                    <h1 class="content-title">Tambah Produk</h1>
                    <p class="content-sub">
                        Lengkapi detail produk baru untuk
                        {{ $store?->name ? 'toko “'.$store->name.'”' : 'toko kamu' }}.
                    </p>
                </div>
            </div>

            {{-- ERROR GLOBAL --}}
            @if ($errors->any())
                <div class="alert-error">
                    <strong>Terjadi kesalahan:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('seller.products.store') }}"
                  enctype="multipart/form-data">
                @csrf

                <div class="product-form-layout">
                    {{-- KIRI: INFO PRODUK --}}
                    <div class="card">
                        <div class="card-title">Informasi Produk</div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name">Nama Produk</label>
                                <input id="name"
                                       type="text"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="description">Deskripsi</label>
                                <textarea id="description"
                                          name="description"
                                          placeholder="Ceritakan detail produk, bahan, ukuran, atau ketentuan jasa...">{{ old('description') }}</textarea>
                            </div>

                            <div class="form-two-col">
                                <div class="form-group">
                                    <label for="price">Harga</label>
                                    <input id="price"
                                           type="number"
                                           min="0"
                                           name="price"
                                           value="{{ old('price') }}"
                                           placeholder="Contoh: 75000"
                                           required>
                                </div>
                                <div class="form-group">
                                    <label for="stock">Stok</label>
                                    <input id="stock"
                                           type="number"
                                           min="0"
                                           name="stock"
                                           value="{{ old('stock',0) }}"
                                           required>
                                </div>
                            </div>

                            {{-- KATEGORI: 3 KARTU SEPERTI DI SHOP --}}
                            <div class="form-group">
                                <div class="category-label-row">
                                    <label for="category_id">Kategori</label>
                                    <span class="category-label-hint">
                                        Pilih salah satu kategori utama produk kamu.
                                    </span>
                                </div>

                                <input type="hidden"
                                       id="category_id"
                                       name="category_id"
                                       value="{{ old('category_id') }}">

                                @if(isset($categories) && $categories->count())
                                    <div class="category-list" id="category-list">
                                        @foreach($categories as $category)
                                            @php
                                                $isSelected = (string)old('category_id') === (string)$category->id;
                                            @endphp
                                            <button type="button"
                                                    class="category-card category-card-{{ $loop->iteration }} {{ $isSelected ? 'is-selected' : '' }}"
                                                    data-id="{{ $category->id }}">
                                                <div class="category-icon">
                                                    @if($loop->iteration === 1)
                                                        <span>👕</span>
                                                    @elseif($loop->iteration === 2)
                                                        <span>🍔</span>
                                                    @else
                                                        <span>🛠</span>
                                                    @endif
                                                </div>
                                                <div class="category-text">
                                                    <div class="category-name">{{ $category->name }}</div>
                                                    <div class="category-desc">
                                                        {{ $category->description ?? 'Kategori utama untuk produk ini.' }}
                                                    </div>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="photo-hint" style="margin-top:4px;">
                                        Belum ada kategori yang tersedia. 
                                        Tambahkan kategori dulu (cek <code>CategorySeeder</code> atau data di tabel <code>categories</code>).
                                    </div>
                                @endif

                                @error('category_id')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Status Produk</label>
                                <div class="status-toggle">
                                    <label>
                                        <input type="radio" name="is_active" value="1"
                                            {{ old('is_active',1)==1 ? 'checked' : '' }}>
                                        Aktif
                                    </label>
                                    <label>
                                        <input type="radio" name="is_active" value="0"
                                            {{ old('is_active',1)==0 ? 'checked' : '' }}>
                                        Draft
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- KANAN: FOTO BARANG --}}
                    <div class="card">
                        <div class="card-title">Foto Barang</div>

                        <div class="photo-wrap">
                            <div class="photo-preview-box">
                                <div class="photo-circle" id="image-preview-wrapper">
                                    <img id="image-preview" src="#" alt="Preview Foto Produk" style="display:none;">
                                    <div class="photo-placeholder" id="image-placeholder">
                                        <i class="bi bi-image"></i>
                                        <span>Belum ada foto</span>
                                    </div>
                                </div>
                                <div class="photo-hint">
                                    Gunakan foto yang jelas, tidak blur, dan background rapi.
                                </div>
                            </div>

                            <div class="form-group" style="margin-top:4px;">
                                <label class="upload-button" for="image">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                    <span>Pilih / Ganti Foto</span>
                                </label>
                                <input id="image"
                                       type="file"
                                       name="image"
                                       accept="image/*"
                                       style="display:none;">
                                <div class="photo-hint" style="margin-top:4px;">
                                    Format: JPG / PNG. Maksimal 2MB.
                                </div>

                                @error('image')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="bi bi-save"></i>
                        <span>Simpan Produk</span>
                    </button>
                    <a href="{{ route('seller.products.index') }}" class="btn-secondary">
                        <i class="bi bi-arrow-left"></i>
                        <span>Batal</span>
                    </a>
                </div>
            </form>
        </section>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // dropdown profile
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

        // preview foto barang
        const fileInput    = document.getElementById('image');
        const imgPreview   = document.getElementById('image-preview');
        const placeholder  = document.getElementById('image-placeholder');

        if (fileInput && imgPreview && placeholder) {
            fileInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    imgPreview.src = e.target.result;
                    imgPreview.style.display = 'block';
                    placeholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            });
        }

        // kategori cards
        const categoryList = document.getElementById('category-list');
        const categoryHiddenInput = document.getElementById('category_id');

        if (categoryList && categoryHiddenInput) {
            const cards = categoryList.querySelectorAll('.category-card');

            cards.forEach(card => {
                card.addEventListener('click', function () {
                    const id = this.getAttribute('data-id');
                    if (!id) return;

                    categoryHiddenInput.value = id;

                    cards.forEach(c => c.classList.remove('is-selected'));
                    this.classList.add('is-selected');
                });
            });

            // sinkronisasi awal: kalau ada old value, pilih kartunya
            if (categoryHiddenInput.value) {
                const active = categoryList.querySelector('.category-card[data-id="' + categoryHiddenInput.value + '"]');
                if (active) {
                    active.classList.add('is-selected');
                }
            } else if (cards.length) {
                // kalau belum ada value, default pilih kartu pertama
                const first = cards[0];
                categoryHiddenInput.value = first.getAttribute('data-id');
                first.classList.add('is-selected');
            }
        }
    });
</script>
</body>
</html>
