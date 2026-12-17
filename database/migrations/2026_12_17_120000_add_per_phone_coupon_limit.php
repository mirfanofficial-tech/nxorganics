<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->unsignedInteger('max_uses_per_phone')->nullable()->after('max_uses');
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->string('phone_key', 20)->nullable()->after('customer_phone');
            $table->index(['coupon_code', 'phone_key']);
        });
        // Backfill existing orders so the limit also sees past usage.
        DB::table('orders')->select('id', 'customer_phone')->orderBy('id')->each(function ($o) {
            $d = preg_replace('/\D+/', '', (string) $o->customer_phone);
            DB::table('orders')->where('id', $o->id)->update(['phone_key' => strlen($d) > 10 ? substr($d, -10) : $d]);
        });
    }
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['coupon_code', 'phone_key']);
            $table->dropColumn('phone_key');
        });
        Schema::table('coupons', fn (Blueprint $t) => $t->dropColumn('max_uses_per_phone'));
    }
};
