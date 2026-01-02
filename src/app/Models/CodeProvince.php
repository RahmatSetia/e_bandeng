<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodeProvince extends Model
{
    protected $table = 'code_provinces';
    protected $fillable = ['province_id', 'province_name'];

    public function cities()
    {
        return $this->hasMany(CodeCity::class, 'province_id', 'province_id');
    }
}
