<x-app-layout>

  <div class="max-w-7xl mx-auto p-6">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-2xl font-bold">Katalog Campify</h1>

      <form method="get" class="flex gap-2">
        <input name="q" value="{{ $q }}" class="border rounded px-3 py-2" placeholder="Cari produk...">
        <button class="px-3 py-2 bg-gray-800 text-white rounded">Cari</button>
      </form>
    </div>

    @if($products->isEmpty())
      <p class="text-gray-600">Belum ada produk.</p>
    @else
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach($products as $p)
          <div class="bg-white border rounded p-4 flex flex-col">
            <div class="text-lg font-semibold mb-1">
              <a href="{{ route('shop.show', $p) }}" class="hover:underline">{{ $p->name }}</a>
            </div>
            <div class="text-sm text-gray-500 mb-2">{{ $p->store?->name }}</div>
            <div class="text-emerald-700 font-bold mb-3">Rp {{ number_format($p->price,0,',','.') }}</div>
            <div class="text-sm text-gray-600 mb-4">{{ \Illuminate\Support\Str::limit($p->description, 90) }}
</div>

            <div class="mt-auto flex gap-2">
              <a href="{{ route('shop.show', $p) }}" class="px-3 py-2 border rounded">Detail</a>

              @auth
              <form method="post" action="{{ route('cart.add', $p) }}" class="ml-auto">
                @csrf
                <input type="hidden" name="qty" value="1">
                <button class="px-3 py-2 bg-emerald-600 text-white rounded">Tambah</button>
              </form>
              @else
              <a href="{{ route('login') }}" class="ml-auto px-3 py-2 bg-emerald-600 text-white rounded">Login untuk beli</a>
              @endauth
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-6">{{ $products->links() }}</div>
    @endif
  </div>
</x-app-layout>
