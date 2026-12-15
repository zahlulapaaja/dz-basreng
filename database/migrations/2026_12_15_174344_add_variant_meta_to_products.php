<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'emoji')) {
                $table->string('emoji', 20)->default('🌶️')->after('name');
            }
            if (!Schema::hasColumn('products', 'spice_label')) {
                $table->string('spice_label', 60)->default('Pedas Gurih')->after('emoji');
            }
            if (!Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable()->after('spice_label');
            }
            if (!Schema::hasColumn('products', 'image_url')) {
                $table->string('image_url')->nullable()->after('description');
            }
            if (!Schema::hasColumn('products', 'active')) {
                $table->boolean('active')->default(true)->after('price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['emoji', 'spice_label']);
        });
    }
};
