<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodeDistrict extends Model
{
    protected $table = 'code_districts';
    protected $fillable = ['district_id', 'district_name'];

    public function city()
    {
        return $this->belongsTo(CodeCity::class, 'city_id', 'city_id');
    }

    public function subdistricts()
    {
        return $this->hasMany(CodeSubDistrict::class, 'district_id', 'district_id');
    }
}
