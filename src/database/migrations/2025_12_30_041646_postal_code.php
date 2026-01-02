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
        Schema::create('postal_codes', function (Blueprint $table) {
            $table->id();
            $table->integer('subdistrict_id');
            $table->integer('district_id');
            $table->integer('city_id');
            $table->integer('province_id');
            $table->integer('postal_code');
            $table->timestamps();

             $table->foreign('subdistrict_id')
                ->references('subdistrict_id')
                ->on('code_subdistricts')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
