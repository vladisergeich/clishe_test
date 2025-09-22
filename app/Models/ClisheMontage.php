<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClisheMontage extends Model
{
    protected $fillable = [
        'stream_number',
        'clishe_order_id',
        'order_number',
        'montage_date',
        'montage_shift',
        'montage_user',
        'montage_note',
        'dismantling_date',
        'dismantling_shift',
        'dismantling_user',
        'dismantling_note',
        'place',
        'comment',
    ];

    protected $casts = [
        'montage_date' => 'date:Y-m-d',
        'dismantling_date' => 'date:Y-m-d',
    ];

    // Если есть родительская модель
    public function clisheOrder()
    {
        return $this->belongsTo(ClisheOrder::class);
    }
}
