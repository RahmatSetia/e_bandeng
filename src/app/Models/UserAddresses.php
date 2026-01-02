<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddresses extends Model
{
    protected $table = 'user_addresses';

    protected $fillable = [
        'user_id',
        'label',
        'recipient_name',
        'phone',
        'address',
        'province_id',
        'province',
        'city_id',
        'city',
        'district_id',
        'district',
        'subdistrict_id',
        'subdistrict',
        'postal_code',
        'coordinates',
        'is_default',
    ];
}
