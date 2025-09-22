<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\{Order,OrderItem,ClisheOrder};

class Item extends Model
{
    use HasFactory;
    protected $guarded = ['id','code'];

    protected $fillable = [
        'code', 'description', 'category', 'customer', 'brand', 'sap_code','subspecies','reduction'
    ];

    public function clisheOrders()
    {
        return $this->hasManyThrough(
            ClisheOrder::class,
            OrderItem::class,
            'item_id', // Внешний ключ в таблице order_items
            'id',   // Внешний ключ в таблице engraving_orders
            'id',         // Локальный ключ в таблице products
            'clishe_order_id'    // Локальный ключ в таблице order_items
        );
    }

    public function lastOkvid()
    {
        return $this->hasManyThrough(
            ClisheOrder::class,
            OrderItem::class,
            'item_id', // Внешний ключ в таблице order_items
            'id', // Внешний ключ в таблице clishe_orders
            'id', // Локальный ключ в текущей модели (например, Product)
            'clishe_order_id' // Локальный ключ в таблице order_items
        )
        ->orderByDesc('layout_date')
        ->limit(1);
    }
}
