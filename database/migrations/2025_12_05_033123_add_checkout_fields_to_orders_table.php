<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Tergantung schema lama, adjust posisi pakai ->after() kalau mau, tapi gak wajib

            // Pemilik toko (1 pesanan = 1 store)
            $table->unsignedBigInteger('store_id')->nullable()->after('user_id');

            // Data pemesan
            $table->string('customer_name')->nullable();
            $table->string('customer_phone', 50)->nullable();
            $table->string('customer_email')->nullable();

            // Catatan pengambilan
            $table->text('shipping_note')->nullable();

            // Pembayaran
            $table->string('payment_method', 20)->nullable();   // qris / cod
            $table->string('payment_status', 20)->nullable();   // pending / unpaid / paid / ...

            // Angka detail
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('shipping_cost', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'store_id',
                'customer_name',
                'customer_phone',
                'customer_email',
                'shipping_note',
                'payment_method',
                'payment_status',
                'subtotal',
                'shipping_cost',
            ]);
        });
    }
};
