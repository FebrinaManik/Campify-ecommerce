<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            // Relasi ke conversations
            $table->unsignedBigInteger('conversation_id');

            // Pengirim pesan (buyer / seller)
            $table->unsignedBigInteger('sender_id');

            // Isi pesan
            $table->text('body');

            // Penanda arah pesan (dipakai di UI)
            $table->boolean('is_from_buyer')->default(true);

            // Read receipt sederhana (opsional, tapi future-proof)
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | INDEXES
            |--------------------------------------------------------------------------
            */
            $table->index('conversation_id');
            $table->index('sender_id');

            /*
            |--------------------------------------------------------------------------
            | FOREIGN KEYS (OPSIONAL)
            |--------------------------------------------------------------------------
            | Aktifkan kalau tabel sudah siap dan mau constraint ketat.
            | Kalau masih development dan sering migrate ulang, aman di-comment dulu.
            */
            // $table->foreign('conversation_id')
            //       ->references('id')
            //       ->on('conversations')
            //       ->onDelete('cascade');

            // $table->foreign('sender_id')
            //       ->references('id')
            //       ->on('users')
            //       ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
