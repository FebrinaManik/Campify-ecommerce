<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use App\Models\Store;
use App\Models\CartItem;
use App\Models\ProductReview;
use App\Models\OrderItem;
use App\Models\Product;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Field yang boleh di-mass assign.
     * Pastikan semua kolom ini ADA di tabel users.
     */
    protected $fillable = [
        'name',
        'email',
        'password',

        // Data registrasi tambahan
        'phone',
        'birthdate',          // kolom DATE di tabel users

        'role',
        'student_id',
        'faculty',

        // Profile (pastikan kolom ada kalau mau dipakai)
        'avatar_path',
    ];

    /**
     * Field yang disembunyikan saat model di-serialize.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast tipe data atribut.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'birthdate'         => 'date',
        'password'          => 'hashed',
    ];

    // ❌ TIDAK ADA lagi:
    // - email_public
    // - birthdate_public
    // - notif_order_email
    // - notif_marketing_email
    // di $fillable / $casts / $attributes

    /**
     * Relasi: satu user punya satu store (toko).
     */
    public function store()
    {
        return $this->hasOne(Store::class);
    }

    /**
     * Relasi: satu user punya banyak cart items.
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Relasi: ulasan produk yang ditulis user ini.
     */
    public function productReviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    // Alias biar pendek kalau mau dipanggil ->reviews
    public function reviews()
    {
        return $this->productReviews();
    }

    /**
     * Cek apakah user ini seller.
     */
    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    /**
     * Cek apakah user ini admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Accessor: URL avatar (dipakai di UI, termasuk blok ulasan).
     */
    public function getAvatarUrlAttribute()
    {
        if (!$this->avatar_path) {
            // ganti path ini kalau default avatar lu beda
            return asset('images/avatar-default.png');
        }

        // Kalau sudah berupa full URL
        if (str_starts_with($this->avatar_path, 'http')) {
            return $this->avatar_path;
        }

        // Kalau sudah /storage/...
        if (str_starts_with($this->avatar_path, '/storage')) {
            return asset($this->avatar_path);
        }

        // Anggap path disimpan dari disk "public"
        return Storage::url($this->avatar_path);
    }

    /**
     * Helper: cek apakah user ini pernah membeli produk tertentu.
     */
    public function hasPurchasedProduct(Product $product): bool
    {
        return OrderItem::where('product_id', $product->id)
            ->whereHas('order', function ($q) {
                $q->where('user_id', $this->id)
                  ->whereIn('status', ['paid', 'completed']);
            })
            ->exists();
    }
}
