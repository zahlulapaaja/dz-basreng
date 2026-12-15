<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel pengaturan PO & Toko yang dikelola Admin
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        // Pastikan tabel orders memiliki kolom status yang mendukung alur verifikasi
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'status')) {
                    $table->string('status')->default('baru')->after('total');
                }
            });
        }

        // Pastikan tabel payments memiliki status & paid_at
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'status')) {
                    $table->string('status')->default('menunggu_verifikasi')->after('proof_path');
                }
                if (!Schema::hasColumn('payments', 'paid_at')) {
                    $table->timestamp('paid_at')->nullable()->after('status');
                }
            });
        }

        // Pastikan tabel products memiliki kolom deskripsi, image_url, dan active
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'description')) {
                    $table->text('description')->nullable()->after('name');
                }
                if (!Schema::hasColumn('products', 'image_url')) {
                    $table->string('image_url')->nullable()->after('description');
                }
                if (!Schema::hasColumn('products', 'active')) {
                    $table->boolean('active')->default(true)->after('price');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
