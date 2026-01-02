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
        Schema::create('code_districts', function (Blueprint $table) {
            $table->id();
            $table->integer('district_id')->unique();
            $table->string('district_name');
            $table->integer('city_id');
            $table->timestamps();

            $table->foreign('city_id')
                ->references('city_id')
                ->on('code_cities')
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
    //         "message": "Success Get District By City ID",
    //         "code": 200,
    //         "status": "success"
    //     },
    //     "data": [
    //         {
    //             "id": 1492,
    //             "name": "CILACAP SELATAN"
    //         },
    //         {
    //             "id": 1493,
    //             "name": "CILACAP TENGAH"
    //         },
    //         {
    //             "id": 1494,
    //             "name": "CILACAP UTARA"
    //         },
    //         {
    //             "id": 1495,
    //             "name": "CIPARI"
    //         },
    //         {
    //             "id": 1496,
    //             "name": "GANDRUNGMANGU"
    //         },
    //         {
    //             "id": 1497,
    //             "name": "JERUKLEGI"
    //         },
    //         {
    //             "id": 1498,
    //             "name": "KARANGPUCUNG"
    //         },
    //         {
    //             "id": 1499,
    //             "name": "KAWUNGANTEN"
    //         },
    //         {
    //             "id": 1500,
    //             "name": "KEDUNGREJA"
    //         },
    //         {
    //             "id": 1501,
    //             "name": "KESUGIHAN"
    //         },
    //         {
    //             "id": 1502,
    //             "name": "MAOS"
    //         },
    //         {
    //             "id": 1503,
    //             "name": "SIDAREJA"
    //         },
    //         {
    //             "id": 1504,
    //             "name": "ADIPALA"
    //         },
    //         {
    //             "id": 1505,
    //             "name": "CIMANGGU"
    //         },
    //         {
    //             "id": 1506,
    //             "name": "PATIMUAN"
    //         },
    //         {
    //             "id": 1507,
    //             "name": "BANTARSARI"
    //         },
    //         {
    //             "id": 1508,
    //             "name": "KAMPUNG LAUT"
    //         },
    //         {
    //             "id": 1509,
    //             "name": "KROYA"
    //         },
    //         {
    //             "id": 1510,
    //             "name": "SAMPANG"
    //         },
    //         {
    //             "id": 1511,
    //             "name": "BINANGUN"
    //         },
    //         {
    //             "id": 1512,
    //             "name": "NUSAWUNGU"
    //         },
    //         {
    //             "id": 1513,
    //             "name": "MAJENANG"
    //         },
    //         {
    //             "id": 1514,
    //             "name": "WANAREJA"
    //         },
    //         {
    //             "id": 1515,
    //             "name": "DAYEUHLUHUR"
    //         }
    //     ]
    // }
};
