<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('total_manual')->default(false)->after('total');
        });
    }
    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn('total_manual'));
    }
};
