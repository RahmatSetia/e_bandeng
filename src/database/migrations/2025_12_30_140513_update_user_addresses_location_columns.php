<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            // tambah kolom baru
            $table->unsignedInteger('subdistrict_id')->after('address');
            $table->string('subdistrict')->after('subdistrict_id');
            $table->unsignedInteger('district_id')->after('subdistrict');
            $table->string('district')->after('district_id');
            $table->unsignedInteger('city_id')->after('district');
            $table->unsignedInteger('province_id')->after('city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            // rollback kolom baru
            $table->dropColumn(['subdistrict_id', 'subdistrict', 'district_id', 'district', 'city_id', 'province_id']);
        });
    }
};
