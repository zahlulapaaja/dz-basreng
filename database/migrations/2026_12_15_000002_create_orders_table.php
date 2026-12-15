<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('customer_name');
            $t->string('phone');
            $t->text('address');
            $t->text('notes')->nullable();
            $t->unsignedInteger('total');
            $t->enum('status', ['baru', 'dibayar', 'diproses', 'dikirim', 'selesai', 'batal'])->default('baru');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
