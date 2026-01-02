<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodePostal extends Model
{
    protected $table = 'postal_codes';
    protected $fillable = ['subdistrict_id', 'district_id', 'city_id', 'province_id', 'postal_code'];

    public function subdistrict()
    {
        return $this->belongsTo(CodeSubDistrict::class, 'subdistrict_id', 'subdistrict_id');
    }
}
