<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodeCity extends Model
{
    protected $table = 'code_cities';
    protected $fillable = ['city_id', 'city_name'];

    public function province()
    {
        return $this->belongsTo(CodeProvince::class, 'province_id', 'province_id');
    }

    public function districts(){
        return $this->hasMany(CodeDistrict::class, 'city_id', 'city_id');
    }
}
