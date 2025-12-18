<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'buyer_id',
        'seller_id',
        'store_id',
        'order_id',
        'last_message',
        'unread_for_buyer',
        'unread_for_seller',
    ];

    protected $casts = [
        'unread_for_buyer'  => 'integer',
        'unread_for_seller' => 'integer',
    ];

    protected $with = [
        'store',
        'order',
    ];

    /* ================= RELATIONS ================= */

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function messages()
    {
        // FK HARUS conversation_id (lihat migration messages)
        return $this->hasMany(Message::class, 'conversation_id');
    }

    /* ================= ACCESSORS ================= */

    public function getStoreNameAttribute(): string
    {
        return $this->store->name ?? 'Toko Kampus';
    }

    public function getOrderCodeAttribute()
    {
        return $this->order->code
            ?? $this->order->order_number
            ?? null;
    }

    public function getUnreadCountAttribute(): int
    {
        return (int) $this->unread_for_buyer;
    }

    /* ================= HELPERS ================= */

    public function markAsReadByBuyer(): void
    {
        if ($this->unread_for_buyer > 0) {
            $this->update(['unread_for_buyer' => 0]);
        }
    }

    public function markAsReadBySeller(): void
    {
        if ($this->unread_for_seller > 0) {
            $this->update(['unread_for_seller' => 0]);
        }
    }

    public function incrementUnreadForSeller(): void
    {
        $this->increment('unread_for_seller');
    }

    public function incrementUnreadForBuyer(): void
    {
        $this->increment('unread_for_buyer');
    }
}
