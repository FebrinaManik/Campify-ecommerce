<x-app-layout>
  {{-- ====== Style khusus halaman detail ====== --}}
  <style>
    :root{
      --brand:#6B43BA; --brand2:#521276;
      --line:#E8E8F3; --muted:#697386;
    }
    /* latar sama dgn login/register */
    .campify-bg{
      background:linear-gradient(180deg,#B0CAFF 0%,#E6F0FF 100%);
    }
    .card{ border:1px solid var(--line); border-radius:18px; background:#fff; box-shadow:0 6px 18px rgba(20,20,60,.04) }
    .chip{ display:inline-flex; align-items:center; gap:.4rem; padding:.35rem .6rem; border-radius:999px; font-size:.78rem; border:1px solid var(--line); background:#fff }
    .title{ color:var(--brand); font-weight:800 }
    .btn-primary{ background:#10B981; color:#fff; border-radius:14px }
    .btn-primary:hover{ background:#0e946c }
    .qty-btn{ width:36px; height:36px; display:grid; place-items:center; border:1px solid var(--line); border-radius:10px; background:#fff }
    .img-main{ border-radius:16px; }
    .thumb{ width:70px; height:70px; border:1px solid var(--line); border-radius:10px; overflow:hidden; cursor:pointer }
    .thumb img{ width:100%; height:100%; object-fit:cover }
    .scrollbar-hide::-webkit-scrollbar{display:none}
    .scrollbar-hide{-ms-overflow-style:none;scrollbar-width:none}
  </style>

  <div class="campify-bg min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6">

      {{-- Flash --}}
      @if(session('success'))
        <div class="mb-4 p-3 rounded bg-emerald-50 text-emerald-700">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="mb-4 p-3 rounded bg-red-50 text-red-700">{{ session('error') }}</div>
      @endif

      <a href="{{ route('shop.index') }}" class="text-sm text-purple-700 hover:underline">&larr; Kembali ke Katalog</a>

      {{-- ====== Kartu detail ====== --}}
      <div class="mt-3 card p-6">
        <div class="grid md:grid-cols-2 gap-6">
          {{-- KIRI: gambar --}}
          <div>
            @php
              $img = $product->image_url ?? $product->image ?? $product->photo ?? $product->thumbnail ?? null;
              $img = $img ? (filter_var($img, FILTER_VALIDATE_URL) ? $img : (str_starts_with($img,'/storage') ? $img : asset($img))) : asset('images/placeholder-product.png');

              // jika punya kolom galeri (array/JSON) boleh diisi di sini; fallback 1 gambar
              $gallery = [];
              if (!empty($product->gallery) && is_array($product->gallery)) {
                  foreach($product->gallery as $g){
                      $gallery[] = filter_var($g, FILTER_VALIDATE_URL) ? $g : (str_starts_with($g,'/storage') ? $g : asset($g));
                  }
              }
              if (empty($gallery)) { $gallery = [$img]; }
            @endphp

            <div class="aspect-square w-full overflow-hidden bg-white">
              <img id="imgMain" src="{{ $gallery[0] }}" alt="{{ $product->name }}" class="img-main w-full h-full object-cover">
            </div>

            @if(count($gallery) > 1)
              <div class="mt-3 flex gap-2 overflow-x-auto scrollbar-hide">
                @foreach($gallery as $g)
                  <button class="thumb" onclick="document.getElementById('imgMain').src='{{ $g }}'">
                    <img src="{{ $g }}" alt="thumb">
                  </button>
                @endforeach
              </div>
            @endif
          </div>

          {{-- KANAN: info --}}
          <div>
            <h1 class="text-2xl md:text-3xl title mb-1">{{ $product->name }}</h1>
            <div class="mb-4">
              <span class="chip">
                {{-- ikon toko kecil --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-700" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M3 9.75A2.25 2.25 0 015.25 7.5h13.5A2.25 2.25 0 0121 9.75V12a.75.75 0 01-.75.75h-.75V18A2.25 2.25 0 0117.25 20.25H6.75A2.25 2.25 0 014.5 18v-5.25H3.75A.75.75 0 013 12V9.75z" />
                </svg>
                Toko: {{ $product->store?->name ?? '—' }}
              </span>
            </div>

            <div class="text-emerald-700 font-extrabold text-3xl mb-4">
              Rp {{ number_format($product->price,0,',','.') }}
            </div>

            <div class="mb-4 flex items-center gap-2">
              @if($product->stock > 0)
                <span class="chip">Stok: {{ $product->stock }}</span>
              @else
                <span class="chip" style="border-color:#FCA5A5;color:#B91C1C;background:#FEF2F2">Stok habis</span>
              @endif
              @if(!empty($product->category?->name))
                <span class="chip">{{ $product->category->name }}</span>
              @endif
            </div>

            <p class="text-gray-700 leading-relaxed mb-6">
              {{ $product->description }}
            </p>

            {{-- Qty + Add to cart --}}
            <div class="flex flex-wrap items-center gap-3">
              @auth
                <form method="post" action="{{ route('cart.add', $product) }}" class="flex items-center gap-3 ml-0">
                  @csrf
                  <div class="flex items-center gap-2">
                    <button type="button" class="qty-btn" onclick="decQty()">−</button>
                    <input id="qtyInput" type="number" name="qty" value="1" min="1" max="{{ max(1,(int)$product->stock) }}"
                           class="w-20 border rounded-xl px-3 py-2 text-center"
                           @disabled($product->stock < 1)>
                    <button type="button" class="qty-btn" onclick="incQty()">+</button>
                  </div>

                  <button class="px-4 py-2 btn-primary font-semibold"
                          @disabled($product->stock < 1)>
                    Tambah ke Keranjang
                  </button>
                </form>
              @else
                <a href="{{ route('login') }}" class="ml-0 px-4 py-2 btn-primary font-semibold">
                  Login untuk beli
                </a>
              @endauth
            </div>
          </div>
        </div>
      </div>

      {{-- ====== Produk Lainnya (horizontal) ====== --}}
      @php
        // ambil beberapa produk lain (aman jika pakai default model Product)
        try {
          $related = \App\Models\Product::query()
            ->where('id','!=',$product->id)
            ->when($product->store_id ?? null, fn($q)=>$q->where('store_id', $product->store_id))
            ->latest()->take(8)->get();
        } catch (\Throwable $e) {
          $related = collect(); // kalau model/relasi beda, tetap aman
        }
      @endphp

      @if($related->isNotEmpty())
        <div class="mt-6">
          <div class="flex items-center gap-3 mb-3">
            <h3 class="text-lg font-bold text-purple-800">Produk Lainnya</h3>
            <div class="flex-1 h-[2px] bg-gradient-to-r from-[#e8ecf6] to-[#cfd8ee] rounded-full"></div>
          </div>

          <div class="overflow-x-auto scrollbar-hide">
            <div class="flex gap-4 pr-2">
              @foreach($related as $p)
                @php
                  $pimg = $p->image_url ?? $p->image ?? $p->photo ?? $p->thumbnail ?? null;
                  $pimg = $pimg ? (filter_var($pimg, FILTER_VALIDATE_URL) ? $pimg : (str_starts_with($pimg,'/storage') ? $pimg : asset($pimg))) : asset('images/placeholder-product.png');
                @endphp
                <div class="card min-w-[230px] p-3">
                  <a href="{{ route('shop.show',$p) }}" class="block overflow-hidden rounded-[14px] mb-3">
                    <img src="{{ $pimg }}" alt="{{ $p->name }}" class="w-full h-36 object-cover">
                  </a>
                  <a href="{{ route('shop.show',$p) }}" class="block line-clamp-2 font-semibold hover:text-purple-700">
                    {{ $p->name }}
                  </a>
                  <div class="mt-1.5 text-emerald-700 font-extrabold">
                    Rp {{ number_format($p->price,0,',','.') }}
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @endif

    </div>
  </div>

  {{-- ====== JS kecil: stepper qty ====== --}}
  <script>
    function decQty(){
      const el = document.getElementById('qtyInput');
      if(!el) return;
      const min = parseInt(el.min || '1',10);
      el.value = Math.max(min, (parseInt(el.value||'1',10) - 1));
    }
    function incQty(){
      const el = document.getElementById('qtyInput');
      if(!el) return;
      const max = parseInt(el.max || '999999',10);
      el.value = Math.min(max, (parseInt(el.value||'1',10) + 1));
    }
  </script>
</x-app-layout>
