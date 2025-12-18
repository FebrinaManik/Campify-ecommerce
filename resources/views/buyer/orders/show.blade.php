{{-- resources/views/buyer/orders/show.blade.php --}}
<x-app-layout>
    {{-- HEADER SLOT --}}
    <x-slot name="header">
        @php
            $status = $order->status;
            $statusText = strtoupper($status);

            $statusClasses = 'bg-slate-100 text-slate-800 border border-slate-200';
            if ($status === 'pending') {
                $statusClasses = 'bg-amber-100 text-amber-800 border border-amber-200';
            } elseif ($status === 'paid') {
                $statusClasses = 'bg-emerald-100 text-emerald-800 border border-emerald-200';
            } elseif (in_array($status, ['processing', 'shipping'])) {
                $statusClasses = 'bg-sky-100 text-sky-800 border border-sky-200';
            } elseif ($status === 'completed') {
                $statusClasses = 'bg-emerald-100 text-emerald-800 border border-emerald-200';
            } elseif ($status === 'cancelled') {
                $statusClasses = 'bg-rose-100 text-rose-800 border border-rose-200';
            }

            $itemsSubtotal = $order->items->sum(function ($it) {
                return (float) $it->qty * (float) $it->price;
            });

            $lastTrx = $order->transactions->sortByDesc('created_at')->first();

            // payment method label
            $paymentMethodLabel = 'Metode belum diatur';
            if ($order->payment_method === 'qris') {
                $paymentMethodLabel = 'QRIS';
            } elseif ($order->payment_method === 'cod') {
                $paymentMethodLabel = 'COD / Bayar di tempat';
            }

            $paymentStatusLabel = strtoupper($order->payment_status ?? 'unpaid');

            // total price fallback: kolom total / total_price
            $orderTotal = $order->total ?? $order->total_price ?? $itemsSubtotal;

            // data QRIS dari toko
            $store      = $order->store;
            // SESUAIKAN: kalau field lu beda, ubah di sini
            $qrisImage  = $store->qris_image_path ?? $store->qris_image ?? null;
            $qrisNote   = $store->qris_note ?? null;

            // kapan QRIS ditampilin besar-besar
            $showQris = session('show_qris')
                || ($order->payment_method === 'qris'
                    && in_array($order->payment_status, ['pending', null])
                    && $order->status === 'pending');
        @endphp

        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">
                    Pembayaran & Detail Pesanan
                </h2>
                <p class="text-sm text-slate-500">
                    Kode pesanan:
                    <span class="font-mono font-semibold text-slate-700">
                        {{ $order->code }}
                    </span>
                </p>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current/70 mr-1.5"></span>
                    {{ $statusText }}
                </span>
                <a href="{{ route('orders.index.buyer') }}"
                   class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm hover:bg-slate-50">
                    <svg class="w-3.5 h-3.5 mr-1.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
                    </svg>
                    Kembali ke pesanan
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto space-y-6 px-4 sm:px-6 lg:px-0">

            {{-- FLASH MESSAGE --}}
            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-start gap-2">
                    <x-heroicon-o-check-circle class="w-4 h-4 mt-0.5 text-emerald-500" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 flex items-start gap-2">
                    <x-heroicon-o-exclamation-triangle class="w-4 h-4 mt-0.5 text-rose-500" />
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- TOP GRID: INFO ORDER + RINGKASAN & AKSI --}}
            <div class="grid gap-6 lg:grid-cols-3">
                {{-- INFO ORDER UTAMA --}}
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 p-5 space-y-4">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Informasi pesanan
                            </p>
                            <p class="mt-1 text-sm text-slate-600">
                                Dibuat pada:
                                <span class="font-medium text-slate-900">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </span>
                            </p>
                            @if($order->updated_at && !$order->updated_at->equalTo($order->created_at))
                                <p class="text-xs text-slate-400 mt-0.5">
                                    Terakhir diupdate: {{ $order->updated_at->format('d M Y, H:i') }}
                                </p>
                            @endif
                        </div>

                        <div class="text-right">
                            <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">
                                Total tagihan
                            </p>
                            <p class="text-lg font-semibold text-violet-700">
                                Rp {{ number_format($orderTotal, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 text-sm text-slate-600">
                        <div class="space-y-1">
                            <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">
                                Pembeli
                            </p>
                            <p class="font-medium text-slate-900">
                                {{ $order->customer_name ?? auth()->user()->name ?? 'Nama tidak tersedia' }}
                            </p>
                            <p class="text-xs text-slate-500">
                                {{ $order->customer_email ?? auth()->user()->email }}
                            </p>
                            @if(!empty($order->customer_phone))
                                <p class="text-xs text-slate-500">
                                    WA: {{ $order->customer_phone }}
                                </p>
                            @endif
                        </div>

                        <div class="space-y-1">
                            <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">
                                Metode pembayaran
                            </p>
                            <p class="font-medium text-slate-900">
                                {{ $paymentMethodLabel }}
                            </p>
                            <p class="text-xs text-slate-500">
                                Status pembayaran:
                                <span class="font-semibold">
                                    {{ $paymentStatusLabel }}
                                </span>
                            </p>

                            @if($lastTrx)
                                <p class="text-[11px] text-slate-400">
                                    Transaksi terakhir:
                                    {{ strtoupper($lastTrx->provider ?? 'MANUAL') }}
                                    ({{ strtoupper($lastTrx->status ?? '-') }})
                                </p>
                            @else
                                <p class="text-[11px] text-slate-400">
                                    Belum ada transaksi tercatat untuk pesanan ini.
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- DETAIL LOKASI / CATATAN PENGIRIMAN --}}
                    @if(!empty($order->shipping_address) || !empty($order->shipping_note))
                        <div class="border-t border-dashed border-slate-200 pt-4 mt-2 text-sm text-slate-600">
                            <p class="text-xs font-medium text-slate-400 uppercase tracking-wide mb-1.5">
                                Lokasi penyerahan barang
                            </p>

                            @if(!empty($order->shipping_address))
                                <p class="text-xs text-slate-600 whitespace-pre-line">
                                    {{ $order->shipping_address }}
                                </p>
                            @endif

                            @if(!empty($order->shipping_note))
                                <p class="mt-1 text-xs text-slate-400">
                                    Catatan: {{ $order->shipping_note }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- RINGKASAN HARGA + AKSI PEMBAYARAN --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex flex-col gap-4">
                    <div>
                        <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">
                            Ringkasan pembayaran
                        </p>
                        <dl class="mt-2 space-y-1 text-sm text-slate-600">
                            <div class="flex justify-between">
                                <dt>Subtotal produk</dt>
                                <dd class="font-medium">
                                    Rp {{ number_format($itemsSubtotal, 0, ',', '.') }}
                                </dd>
                            </div>

                            @if(!empty($order->shipping_cost))
                                <div class="flex justify-between">
                                    <dt>Ongkos kirim</dt>
                                    <dd class="font-medium">
                                        Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                                    </dd>
                                </div>
                            @endif

                            @if(!empty($order->discount_amount))
                                <div class="flex justify-between text-emerald-600">
                                    <dt>Diskon</dt>
                                    <dd class="font-medium">
                                        - Rp {{ number_format($order->discount_amount, 0, ',', '.') }}
                                    </dd>
                                </div>
                            @endif
                        </dl>

                        <div class="border-t border-dashed border-slate-200 mt-3 pt-3 flex justify-between items-center">
                            <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">
                                Total tagihan
                            </span>
                            <span class="text-lg font-semibold text-violet-700">
                                Rp {{ number_format($orderTotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    {{-- BLOK KHUSUS SESUAI METODE PEMBAYARAN --}}
                    <div class="mt-1 space-y-3">
                        {{-- QRIS --}}
                        @if($order->payment_method === 'qris')
                            @if($showQris)
                                <div class="rounded-xl border border-violet-200 bg-violet-50/70 px-3 py-3 text-xs text-slate-700 flex gap-3">
                                    <div class="mt-0.5">
                                        <svg class="w-4 h-4 text-violet-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                             viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M4.5 8.25A2.25 2.25 0 0 1 6.75 6h2.25M4.5 15.75A2.25 2.25 0 0 0 6.75 18h2.25M18 6h-2.25A2.25 2.25 0 0 0 13.5 8.25M18 18h-2.25A2.25 2.25 0 0 1 13.5 15.75M9 9h.008v.008H9V9Zm6 6h.008v.008H15V15Z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-slate-900 text-sm mb-1">
                                            Bayar via QRIS toko
                                        </p>
                                        <p class="mb-2">
                                            Scan QR di bawah dengan aplikasi e-wallet / m-banking kamu,
                                            lalu kirim bukti transfer ke penjual lewat chat Campify.
                                        </p>

                                        @if($qrisImage)
                                            <div class="mt-2 border border-dashed border-violet-300 rounded-xl bg-white p-2 flex justify-center">
                                                <img src="{{ asset('storage/'.$qrisImage) }}"
                                                     alt="QRIS {{ $store->name ?? 'toko' }}"
                                                     class="max-h-64 w-auto">
                                            </div>
                                        @else
                                            <p class="text-xs text-rose-500 mt-1">
                                                QRIS toko belum diunggah. Hubungi penjual untuk instruksi pembayaran.
                                            </p>
                                        @endif

                                        @if($qrisNote)
                                            <p class="mt-2 text-[11px] text-slate-500">
                                                Catatan dari penjual: {{ $qrisNote }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="rounded-xl bg-amber-50 border border-amber-200 px-3 py-2.5 text-xs text-amber-800">
                                    Metode pembayaran untuk pesanan ini adalah
                                    <span class="font-semibold">QRIS</span>. Kalau belum menerima QR
                                    dari penjual, hubungi mereka lewat chat.
                                </div>
                            @endif
                        @elseif($order->payment_method === 'cod')
                            {{-- COD --}}
                            <div class="rounded-xl bg-sky-50 border border-sky-200 px-3 py-2.5 text-xs text-sky-800">
                                <p class="font-semibold text-slate-900 text-sm mb-1">
                                    COD / Bayar di tempat
                                </p>
                                <p>
                                    Pembayaran akan dilakukan langsung saat ketemuan di kampus / titik temu
                                    yang disepakati. Penjual akan mengonfirmasi di sistem setelah barang kamu terima.
                                </p>
                            </div>
                        @endif

                        {{-- BLOK DEV: SIMULASI BAYAR (DUMMY) --}}
                        @if($order->status === 'pending')
                            <div class="rounded-xl bg-amber-50 border border-amber-200 px-3 py-2.5 text-xs text-amber-800 flex gap-2">
                                <svg class="w-4 h-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM12 15.75h.007v.008H12z"/>
                                </svg>
                                <p>
                                    Pesanan masih <span class="font-semibold">PENDING</span>. Untuk keperluan
                                    uji coba, kamu bisa klik tombol di bawah untuk menandai pesanan ini
                                    sebagai <b>PAID</b>.
                                </p>
                            </div>

                            <form method="POST" action="{{ route('orders.pay.buyer', $order) }}" class="space-y-2">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center rounded-full bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-violet-700 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-1">
                                    <svg class="w-4 h-4 mr-1.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                         viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M2.25 8.25h19.5M4.5 6h15a1.5 1.5 0 0 1 1.5 1.5v9a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 16.5v-9A1.5 1.5 0 0 1 4.5 6Zm3 9h3.75"/>
                                    </svg>
                                    Bayar sekarang
                                </button>
                            </form>
                        @else
                            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2.5 text-xs text-emerald-800 flex gap-2">
                                <svg class="w-4 h-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                                <p>
                                    Pembayaran untuk pesanan ini sudah diproses.
                                    Status pesanan:
                                    <span class="font-semibold">{{ strtoupper($order->status) }}</span>.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- DAFTAR ITEM PESANAN --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">
                            Item dalam pesanan
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $order->items->count() }} produk dari toko {{ optional($order->store)->name ?? 'Mahasiswa' }}.
                        </p>
                    </div>
                </div>

                @if($order->items->isEmpty())
                    <p class="text-sm text-slate-500">
                        Tidak ada item di pesanan ini.
                    </p>
                @else
                    <div class="border border-slate-100 rounded-xl overflow-hidden">
                        <table class="min-w-full divide-y divide-slate-100 text-sm">
                            <thead class="bg-slate-50/80">
                            <tr class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <th class="px-4 py-3 text-left">Produk</th>
                                <th class="px-4 py-3 text-left">Toko</th>
                                <th class="px-4 py-3 text-center">Qty</th>
                                <th class="px-4 py-3 text-right">Harga satuan</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($order->items as $it)
                                <tr>
                                    <td class="px-4 py-3 align-top">
                                        <div class="font-medium text-slate-900">
                                            {{ $it->product->name ?? 'Produk tidak tersedia' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="text-xs text-slate-500">
                                            {{ optional(optional($it->product)->store)->name ?? 'Toko Mahasiswa' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top text-center">
                                        <span class="inline-flex items-center justify-center rounded-full bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-700 border border-slate-100">
                                            {{ $it->qty }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 align-top text-right whitespace-nowrap text-slate-700">
                                        Rp {{ number_format($it->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 align-top text-right whitespace-nowrap font-semibold text-slate-900">
                                        Rp {{ number_format($it->qty * $it->price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- HISTORI TRANSAKSI (KALAU ADA) --}}
            @if($order->transactions->count())
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
                    <p class="text-sm font-semibold text-slate-900 mb-2">
                        Riwayat transaksi
                    </p>
                    <p class="text-xs text-slate-500 mb-4">
                        Log pembayaran yang tercatat untuk pesanan ini.
                    </p>

                    <div class="space-y-3 text-sm">
                        @foreach($order->transactions->sortBy('created_at') as $trx)
                            <div class="flex items-start justify-between gap-4 rounded-xl border border-slate-100 bg-slate-50/60 px-3 py-2.5">
                                <div>
                                    <p class="font-medium text-slate-900">
                                        {{ strtoupper($trx->provider ?? 'DUMMY') }}
                                        <span class="text-xs font-normal text-slate-500">
                                            ({{ $trx->ref_code ?? 'Tanpa kode' }})
                                        </span>
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        Dibuat: {{ optional($trx->created_at)->format('d M Y, H:i') ?? '-' }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs font-semibold text-slate-700">
                                        Status: {{ strtoupper($trx->status ?? '-') }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        Rp {{ number_format($trx->amount ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
