<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            // sesuaikan kalau user table lu beda
            $table->unsignedBigInteger('buyer_id');
            $table->unsignedBigInteger('seller_id')->nullable();
            $table->unsignedBigInteger('store_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();

            $table->string('last_message')->nullable();

            $table->unsignedInteger('unread_for_buyer')->default(0);
            $table->unsignedInteger('unread_for_seller')->default(0);

            $table->timestamps();

            // foreign key opsional (hapus kalau belum punya tabelnya)
            // $table->foreign('buyer_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('seller_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('store_id')->references('id')->on('stores')->onDelete('set null');
            // $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
