<x-app-layout>
  <div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Order {{ $order->code }}</h1>

    <div class="bg-white border rounded p-4 mb-4">
      <p><b>Pembeli:</b> {{ $order->user->name }} ({{ $order->phone }})</p>
      <p><b>Alamat:</b> {{ $order->shipping_address }}</p>
      <p><b>Status:</b> <span class="capitalize">{{ $order->status }}</span></p>
    </div>

    <div class="bg-white border rounded p-4 mb-4">
      <h2 class="font-semibold mb-2">Item</h2>
      <table class="min-w-full text-sm">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-2 border">Produk</th>
            <th class="px-4 py-2 border">Qty</th>
            <th class="px-4 py-2 border">Harga</th>
            <th class="px-4 py-2 border">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @foreach($order->items as $it)
            <tr>
              <td class="px-4 py-2 border">{{ $it->product->name }}</td>
              <td class="px-4 py-2 border">{{ $it->qty }}</td>
              <td class="px-4 py-2 border">Rp {{ number_format($it->price,0,',','.') }}</td>
              <td class="px-4 py-2 border">Rp {{ number_format($it->subtotal,0,',','.') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
      <div class="text-right font-bold mt-3">Total: Rp {{ number_format($order->total_price,0,',','.') }}</div>
    </div>

    {{-- Form ubah status sederhana --}}
    @php
      $can = [
        'pending'    => ['processing','cancelled'],
        'paid'       => ['processing','cancelled'],
        'processing' => ['shipped','cancelled'],
        'shipped'    => ['completed'],
      ];
      $targets = $can[$order->status] ?? [];
    @endphp

    @if($targets)
      <div class="bg-white border rounded p-4">
        <h2 class="font-semibold mb-2">Ubah Status</h2>
        <div class="flex gap-2">
          @foreach($targets as $st)
            <form method="post" action="{{ route('seller.orders.updateStatus',$order) }}">
              @csrf @method('PATCH')
              <input type="hidden" name="status" value="{{ $st }}">
              <button class="px-3 py-2 rounded bg-gray-800 text-white capitalize">{{ $st }}</button>
            </form>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</x-app-layout>
