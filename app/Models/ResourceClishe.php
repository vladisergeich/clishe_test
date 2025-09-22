<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceClishe extends Model
{
    protected $fillable = [
        'sequence_number',
        'clishe_order_plate_id',
        'order_number',
        'edition',
        'edition_date',
    ];

    protected $casts = [
        'edition_date' => 'date:Y-m-d',
    ];

    public function clisheOrderPlate()
    {
        return $this->belongsTo(ClisheOrderPlate::class);
    }
}
