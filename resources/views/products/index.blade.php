<x-app-layout>
  <div class="max-w-7xl mx-auto p-6">
    <form class="mb-4 flex gap-2">
      <input name="s" value="{{ request('s') }}" placeholder="Cari produk..." class="border rounded px-3 py-2 w-full">
      <button class="bg-blue-600 text-white rounded px-4 py-2">Cari</button>
    </form>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      @foreach($products as $p)
        <a href="{{ route('products.show',$p) }}" class="border rounded-lg p-3 hover:shadow">
          <div class="font-semibold">{{ $p->name }}</div>
          <div class="text-emerald-600 font-bold mt-1">Rp {{ number_format($p->price,0,',','.') }}</div>
        </a>
      @endforeach
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
  </div>
</x-app-layout>
