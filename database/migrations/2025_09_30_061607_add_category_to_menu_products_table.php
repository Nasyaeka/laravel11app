<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_products', function (Blueprint $table) {
            $table->string('category')->after('name'); // tambahkan kolom category setelah name
        });
    }

    public function down(): void
    {
        Schema::table('menu_products', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
