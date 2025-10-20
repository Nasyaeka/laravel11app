<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users_new', function (Blueprint $table) {
            $table->string('gender')->nullable()->after('name'); // jenis kelamin
            $table->string('profile_photo')->nullable()->after('phone');
            $table->text('address')->nullable()->after('profile_photo');
            $table->string('city')->nullable()->after('address');
            $table->string('postal_code')->nullable()->after('city');
        });
    }

    public function down(): void
    {
        Schema::table('users_new', function (Blueprint $table) {
            $table->dropColumn(['gender','profile_photo','address','city','postal_code']);
        });
    }
};

