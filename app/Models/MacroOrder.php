<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{ClisheOrder, Customer};

class MacroOrder extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function clisheOrders()
    {
        return $this->hasMany(ClisheOrder::class,'macro_order_id')->orderBy('sequence_number');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class,'id','customer_id');
    }
}
