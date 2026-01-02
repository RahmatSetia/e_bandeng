<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodeSubDistrict extends Model
{
    protected $table = 'code_subdistricts';
    protected $fillable = ['subdistrict_id', 'subdistrict_name', 'district_id'];

    public function district()
    {
        return $this->belongsTo(CodeDistrict::class, 'district_id', 'district_id');
    }

    public function postals()
    {
        return $this->hasMany(CodePostal::class, 'subdistrict_id', 'subdistrict_id');
    }

}
