<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['number', 'customer_name', 'total_price', 'status', 'snap_token'];
}