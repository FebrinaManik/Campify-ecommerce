{{-- resources/views/seller/products/edit.blade.php --}}
<x-app-layout>
  <div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Produk</h1>

    @if ($errors->any())
      <div class="mb-4 p-3 bg-red-50 text-red-700 rounded">
        <ul class="list-disc pl-5">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST"
          action="{{ route('seller.products.update', $product) }}"
          enctype="multipart/form-data"
          class="space-y-3">
      @csrf
      @method('PUT')

      {{-- Nama produk --}}
      <input
        type="text"
        name="name"
        value="{{ old('name', $product->name) }}"
        class="border rounded w-full px-3 py-2"
        placeholder="Nama produk"
        required
      >

      {{-- Deskripsi --}}
      <textarea
        name="description"
        class="border rounded w-full px-3 py-2"
        rows="4"
        placeholder="Deskripsi produk (optional)"
      >{{ old('description', $product->description) }}</textarea>

      {{-- Harga & Stok --}}
      <div class="grid grid-cols-2 gap-3">
        <input
          type="number"
          name="price"
          value="{{ old('price', $product->price) }}"
          class="border rounded w-full px-3 py-2"
          placeholder="Harga"
          min="0"
          required
        >
        <input
          type="number"
          name="stock"
          value="{{ old('stock', $product->stock) }}"
          class="border rounded w-full px-3 py-2"
          placeholder="Stok"
          min="0"
          required
        >
      </div>

      {{-- Kategori --}}
      <select name="category_id" class="border rounded w-full px-3 py-2">
        <option value="">— Pilih kategori —</option>
        @foreach ($categories as $c)
          <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>
            {{ $c->name }}
          </option>
        @endforeach
      </select>

      {{-- Thumbnail --}}
      @if ($product->thumbnail_path)
        <div class="mb-2">
          <p class="text-sm text-gray-600 mb-1">Thumbnail sekarang:</p>
          <img src="{{ asset('storage/'.$product->thumbnail_path) }}"
               alt="Thumbnail"
               class="w-40 rounded border">
        </div>
      @endif

      <input
        type="file"
        name="thumbnail"
        class="border rounded w-full px-3 py-2"
        accept="image/*"
      >

      <div class="flex gap-2 mt-3">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
          Update
        </button>
        <a href="{{ route('seller.products.index') }}"
           class="px-4 py-2 rounded border">
          Kembali
        </a>
      </div>
    </form>
  </div>
</x-app-layout>
