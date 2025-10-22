<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeProducts extends Model
{
    protected $table = 'home_products';

    protected $fillable = ['product_id', 'caption'];

    //one to one on Products
    
}
