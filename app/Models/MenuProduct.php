<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuProduct extends Model
{
    protected $fillable = ['name','description','price','discount_percent','stock','category','image'];
}
