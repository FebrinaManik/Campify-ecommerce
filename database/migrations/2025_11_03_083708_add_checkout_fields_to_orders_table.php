<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $t) {
            if (!Schema::hasColumn('orders','code'))            $t->string('code')->unique()->after('user_id');
            if (!Schema::hasColumn('orders','total_price'))     $t->unsignedBigInteger('total_price')->after('code');
            if (!Schema::hasColumn('orders','status'))          $t->string('status')->default('pending')->after('total_price');
            if (!Schema::hasColumn('orders','shipping_address'))$t->string('shipping_address')->nullable()->after('status');
            if (!Schema::hasColumn('orders','phone'))           $t->string('phone')->nullable()->after('shipping_address');
        });
    }
    public function down(): void {
        Schema::table('orders', function (Blueprint $t) {
            foreach (['code','total_price','status','shipping_address','phone'] as $c)
                if (Schema::hasColumn('orders',$c)) $t->dropColumn($c);
        });
    }
};
