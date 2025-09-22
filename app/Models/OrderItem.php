<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\{Item,Order,ClisheOrderStatus};

class OrderItem extends Model
{
    use HasFactory;
    protected $guarded = ['id','clishe_order_id','item_id'];

    protected $fillable = [
        'item_id','streams_quantity','note','width','status_id','clishe_order_id'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function status()
    {
        return $this->hasOne(ClisheOrderStatus::class,'id','status_id');
    }
}
