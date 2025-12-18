<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('order_items', function (Blueprint $t) {
            if (!Schema::hasColumn('order_items','subtotal'))
                $t->unsignedBigInteger('subtotal')->after('price');
        });
    }
    public function down(): void {
        Schema::table('order_items', function (Blueprint $t) {
            if (Schema::hasColumn('order_items','subtotal')) $t->dropColumn('subtotal');
        });
    }
};
