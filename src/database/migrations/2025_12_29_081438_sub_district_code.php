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
        Schema::create('code_subdistricts', function (Blueprint $table) {
            $table->id();
            $table->integer('subdistrict_id')->unique();
            $table->string('subdistrict_name');
            $table->integer('district_id');
            $table->timestamps();

            $table->foreign('district_id')
                ->references('district_id')
                ->on('code_districts')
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

    //     {
    //     "meta": {
    //         "message": "Success Get Sub District By District ID",
    //         "code": 200,
    //         "status": "success"
    //     },
    //     "data": [
    //         {
    //             "id": 19146,
    //             "name": "GUNUNGREJA",
    //             "zip_code": "53261"
    //         },
    //         {
    //             "id": 19147,
    //             "name": "KARANGGEDANG",
    //             "zip_code": "53261"
    //         },
    //         {
    //             "id": 19148,
    //             "name": "KUNCI",
    //             "zip_code": "53261"
    //         },
    //         {
    //             "id": 19149,
    //             "name": "MARGASARI",
    //             "zip_code": "53261"
    //         },
    //         {
    //             "id": 19150,
    //             "name": "PENYARANG",
    //             "zip_code": "53261"
    //         },
    //         {
    //             "id": 19151,
    //             "name": "SIDAMULYA",
    //             "zip_code": "53261"
    //         },
    //         {
    //             "id": 19152,
    //             "name": "SIDAREJA",
    //             "zip_code": "53261"
    //         },
    //         {
    //             "id": 19153,
    //             "name": "SUDAGARAN",
    //             "zip_code": "53261"
    //         },
    //         {
    //             "id": 19154,
    //             "name": "TEGALSARI",
    //             "zip_code": "53261"
    //         },
    //         {
    //             "id": 19155,
    //             "name": "TINGGARJAYA",
    //             "zip_code": "53261"
    //         }
    //     ]
    // }
};
