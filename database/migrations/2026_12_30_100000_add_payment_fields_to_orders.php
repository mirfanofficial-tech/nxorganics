<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->string('payment_reference', 64)->nullable()->index()->after('payment_status');
            $t->timestamp('paid_at')->nullable()->after('payment_reference');
            $t->json('payment_meta')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropColumn(['payment_reference', 'paid_at', 'payment_meta']);
        });
    }
};
