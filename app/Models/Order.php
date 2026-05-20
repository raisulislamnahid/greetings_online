<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OrderStatus;
use App\Models\OrderDetail;

class Order extends Model
{
    use HasFactory;

    public function status()
    {
        return $this->hasMany(OrderStatus::class , 'id' ,'order_id');
    }


    
}
