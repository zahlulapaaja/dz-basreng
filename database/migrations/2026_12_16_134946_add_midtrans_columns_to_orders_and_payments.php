<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('snap_token')->nullable()->after('status');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('transaction_id')->nullable()->after('method');
            $table->string('midtrans_order_id')->nullable()->unique()->after('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('snap_token');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['transaction_id', 'midtrans_order_id']);
        });
    }
};
