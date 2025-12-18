<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('transactions', function (Blueprint $t) {
            if (!Schema::hasColumn('transactions','amount'))   $t->unsignedBigInteger('amount')->after('order_id');
            if (!Schema::hasColumn('transactions','status'))   $t->string('status')->default('pending')->after('amount');
            if (!Schema::hasColumn('transactions','provider')) $t->string('provider')->nullable()->after('status');
            if (!Schema::hasColumn('transactions','ref_code')) $t->string('ref_code')->nullable()->after('provider');
        });
    }
    public function down(): void {
        Schema::table('transactions', function (Blueprint $t) {
            foreach (['amount','status','provider','ref_code'] as $c)
                if (Schema::hasColumn('transactions',$c)) $t->dropColumn($c);
        });
    }
};
