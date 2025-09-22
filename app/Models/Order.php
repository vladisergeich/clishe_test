<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\{OrderItem,ClisheOrder};

class Order extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $fillable = [
        'order_number',
        'status',
        'support_manager_code',
        'support_manager_name',
        'print_machine_center',
        'customer_id',
        'designer_code',
        'designer_name',
        'comment'
    ];

    public function clisheOrders()
    {
        return $this->hasMany(ClisheOrder::class, 'order_id','id');
    }
}
