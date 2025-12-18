<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh di-mass-assign (dipakai di Order::create()).
     * SESUAI dengan yang kita kirim dari CheckoutController.
     */
    protected $fillable = [
        'user_id',
        'store_id',          // toko pemilik pesanan (1 checkout = 1 store)
        'code',              // optional: kode unik order

        // data pemesan
        'customer_name',
        'customer_phone',
        'customer_email',

        // pengantaran / titik temu di kampus
        'shipping_address',
        'shipping_note',

        // pembayaran
        'payment_method',    // qris / cod
        'payment_status',    // pending / unpaid / paid / dll
        'payment_code',      // kode unik bayar (opsional)
        'payment_qr_url',    // URL gambar QR (opsional)
        'payment_expired_at',

        // angka
        'subtotal',
        'shipping_cost',
        'total_price',

        // status order (logistik)
        'status',

        // LEGACY: biar gak rusak kalau masih ada kolom lama
        'phone',
    ];

    protected $casts = [
        'subtotal'         => 'decimal:2',
        'shipping_cost'    => 'decimal:2',
        'total_price'      => 'decimal:2',
        'payment_expired_at' => 'datetime',
    ];

    // SESUAIKAN kalau di database status-nya beda
    public const STATUS_PENDING   = 'pending';
    public const STATUS_PAID      = 'paid';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Kalau di schema ada store_id (sesuai checkout)
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes – sering dipakai di dashboard
    |--------------------------------------------------------------------------
    */

    // Semua order yang berisi produk dari store tertentu
    public function scopeForStore($query, int $storeId)
    {
        // tetap pakai relasi ke items->product biar back-compat
        return $query->whereHas('items.product', function ($q) use ($storeId) {
            $q->where('store_id', $storeId);
        });
    }

    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors / Helper
    |--------------------------------------------------------------------------
    */

    // total item (qty) dalam 1 order
    public function getItemsCountAttribute(): int
    {
        return (int) $this->items()->sum('qty');
    }

    // apakah order sudah dibayar
    public function getIsPaidAttribute(): bool
    {
        return in_array($this->status, [self::STATUS_PAID, self::STATUS_COMPLETED], true);
    }

    // label status untuk ditampilkan di view
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING   => 'Menunggu Pembayaran',
            self::STATUS_PAID      => 'Sudah Dibayar',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default                => ucfirst($this->status ?? 'Unknown'),
        };
    }
}
