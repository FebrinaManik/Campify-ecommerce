<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'slug',
        'description',
        'stock',
        'price',
        'image',      // path relatif file gambar
        'is_active',
    ];

    protected $casts = [
        'price'     => 'decimal:2',
        'stock'     => 'integer',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)
                     ->where('stock', '>', 0);
    }

    public function scopeSearch($query, string $search)
    {
        $search = trim($search);
        if ($search === '') {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhereHas('store', function ($s) use ($search) {
                  $s->where('name', 'like', "%{$search}%");
              })
              ->orWhereHas('category', function ($c) use ($search) {
                  $c->where('name', 'like', "%{$search}%");
              });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors - URL Gambar Utama
    |--------------------------------------------------------------------------
    | Bisa dipakai:
    | - $product->thumbnail_url
    | - $product->image_url (alias)
    */
    public function getThumbnailUrlAttribute()
    {
        // Ambil path dari beberapa kemungkinan kolom lama
        $path = $this->image
            ?? ($this->thumbnail_path ?? null)
            ?? ($this->photo ?? null)
            ?? ($this->thumbnail ?? null);

        // 1. Kalau tidak ada gambar sama sekali → pakai placeholder
        if (! $path) {
            return asset('images/placeholder-product.png');
        }

        // Normalisasi basic
        $path = trim(str_replace('\\', '/', $path));

        // 2. Kalau sudah full URL (CDN / external)
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        // 3. Path yang sudah mengandung "storage/..."
        if (Str::startsWith($path, ['/storage', 'storage/'])) {
            // hasilkan URL dengan host + port dari request sekarang
            return url('/' . ltrim($path, '/'));
        }

        // 4. Path yang diawali "public/..." (kadang hasil move manual ke public)
        if (Str::startsWith($path, ['public/'])) {
            $publicRelative = substr($path, strlen('public/'));
            return asset($publicRelative);
        }

        // 5. Path yang jelas-jelas folder di public (tanpa storage)
        if (Str::startsWith($path, ['images/', 'img/', 'uploads/', 'upload/', 'assets/'])) {
            return asset($path);
        }

        // 6. Default: anggap file disimpan di storage/app/public/<path>
        // kita bikin URL relatif: /storage/<path>
        return url('/storage/' . ltrim($path, '/'));
    }

    /**
     * Alias biar bisa dipanggil $product->image_url
     */
    public function getImageUrlAttribute()
    {
        return $this->thumbnail_url;
    }

    /*
    |--------------------------------------------------------------------------
    | Statistik & Helper
    |--------------------------------------------------------------------------
    */
    public function getRatingAverageAttribute(): float
    {
        $avg = $this->reviews()->avg('rating');

        return $avg ? round((float) $avg, 1) : 0.0;
    }

    public function getRatingCountAttribute(): int
    {
        return (int) $this->reviews()->count();
    }

    public function isAvailable(): bool
    {
        return $this->is_active && $this->stock > 0;
    }

    public function decreaseStock(int $quantity): void
    {
        $this->decrement('stock', $quantity);
    }

    public function increaseStock(int $quantity): void
    {
        $this->increment('stock', $quantity);
    }

    public function getSoldQuantityAttribute(): int
    {
        return (int) $this->orderItems()->sum('qty');
    }

    public function getTotalRevenueAttribute(): float
    {
        return (float) $this->orderItems()->sum('subtotal');
    }
}
