<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Conversation;
use App\Models\Store;

class ChatController extends Controller
{
    /**
     * Tampilkan daftar chat + (opsional) thread yang lagi dibuka.
     *
     * GET /chat -> chat.index.buyer
     * aktif thread via: /chat?thread=ID
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (! class_exists(Conversation::class)) {
            return view('buyer.chat.index', [
                'user'         => $user,
                'threads'      => collect(),
                'activeThread' => null,
                'messages'     => collect(),
            ]);
        }

        // Ambil daftar thread buyer (sidebar)
        $threads = Conversation::query()
            ->with(['store', 'order']) // order untuk order_code; store untuk store_name
            ->where('buyer_id', $user->id)
            ->orderByDesc('updated_at')
            ->get();

        // Normalisasi data agar Blade aman
        $threads = $threads->map(function ($t) {
            $t->store_name   = $t->store_name ?? ($t->store->name ?? 'Toko Kampus');
            $t->last_message = $t->last_message ?? 'Mulai percakapan dengan penjual.';
            $t->unread_count = $t->unread_count ?? (int) ($t->unread_for_buyer ?? 0);
            $t->order_code   = $t->order_code ?? null;
            return $t;
        });

        $activeThread = null;
        $messages     = collect();

        $threadId = $request->query('thread');

        if ($threadId) {
            // cari dari collection dulu
            $activeThread = $threads->firstWhere('id', (int) $threadId);

            // fallback query langsung
            if (! $activeThread) {
                $activeThread = Conversation::query()
                    ->with(['store', 'order'])
                    ->where('buyer_id', $user->id)
                    ->whereKey($threadId)
                    ->first();

                if ($activeThread) {
                    $activeThread->store_name   = $activeThread->store_name ?? ($activeThread->store->name ?? 'Toko Kampus');
                    $activeThread->last_message = $activeThread->last_message ?? 'Mulai percakapan dengan penjual.';
                    $activeThread->unread_count = $activeThread->unread_count ?? (int) ($activeThread->unread_for_buyer ?? 0);
                    $activeThread->order_code   = $activeThread->order_code ?? null;
                }
            }

            if ($activeThread) {
                // messages
                if (method_exists($activeThread, 'messages')) {
                    $messages = $activeThread->messages()
                        ->orderBy('created_at')
                        ->get();
                }

                // mark read buyer
                if (method_exists($activeThread, 'markAsReadByBuyer')) {
                    $activeThread->markAsReadByBuyer();
                } else {
                    // fallback: set unread_for_buyer = 0 (match DB Anda)
                    if (isset($activeThread->unread_for_buyer)) {
                        $activeThread->unread_for_buyer = 0;
                        $activeThread->save();
                    }
                }
            }
        }

        return view('buyer.chat.index', [
            'user'         => $user,
            'threads'      => $threads,
            'activeThread' => $activeThread,
            'messages'     => $messages,
        ]);
    }

    /**
     * Kirim pesan baru di sebuah thread.
     *
     * POST /chat/send/{thread} -> chat.send.buyer
     */
    public function send(Request $request, Conversation $thread)
    {
        $user = $request->user();

        // Security: buyer harus pemilik thread
        if ((int) $thread->buyer_id !== (int) $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
        ]);

        DB::transaction(function () use ($thread, $user, $validated) {
            if (! method_exists($thread, 'messages')) {
                abort(500, 'Relasi messages() belum tersedia pada model Conversation.');
            }

            // Buat message
            $thread->messages()->create([
                'sender_id'     => $user->id,
                'body'          => $validated['message'],
                // Kalau kolom ini tidak ada di tabel messages, hapus baris ini:
                'is_from_buyer' => true,
            ]);

            // Update ringkasan thread (sidebar)
            $thread->last_message = $validated['message'];

            // Unread untuk seller (pakai helper model kalau ada)
            if (method_exists($thread, 'incrementUnreadForSeller')) {
                $thread->incrementUnreadForSeller();
            } else {
                // fallback: match DB Anda
                $thread->unread_for_seller = (int) ($thread->unread_for_seller ?? 0) + 1;
            }

            // Naikkan thread ke atas (updated_at)
            $thread->touch();
            $thread->save();
        });

        return redirect()->route('chat.index.buyer', ['thread' => $thread->id]);
    }

    /**
     * Mulai chat dari store (tombol "Chat Penjual")
     *
     * GET /chat/start/{store} -> chat.start.buyer
     */
    public function start(Store $store, Request $request)
    {
        $user = $request->user();

        // Ambil seller_id dari store bila tersedia (umum: stores.user_id)
        $sellerId = null;
        if (isset($store->user_id)) {
            $sellerId = $store->user_id;
        } elseif (method_exists($store, 'user') && $store->relationLoaded('user') && $store->user) {
            $sellerId = $store->user->id;
        } elseif (method_exists($store, 'owner') && $store->relationLoaded('owner') && $store->owner) {
            $sellerId = $store->owner->id;
        }

        $thread = Conversation::firstOrCreate(
            [
                'buyer_id' => $user->id,
                'store_id' => $store->id,
            ],
            [
                'seller_id'    => $sellerId,
                'last_message' => 'Mulai percakapan dengan penjual.',
                'unread_for_buyer'  => 0,
                'unread_for_seller' => 0,
            ]
        );

        return redirect()->route('chat.index.buyer', ['thread' => $thread->id]);
    }
}
