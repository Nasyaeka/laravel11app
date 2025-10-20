<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'invoice','user_id','total_amount','items',
        'payment_method','courier','shipping_cost','address',
        'payment_status','shipping_status','payment_url','raw_gateway_response'
    ];

    protected $casts = [
        'items' => 'array',
        'raw_gateway_response' => 'array',
    ];
}
