<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\{ClisheOrder,Liniature,Corner,Dot,ProductionReason,OrderReason,ClisheNote,ResourceClishe};

class ClisheOrderPlate extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    protected $fillable = [
        'sequence_number','clishe_order_id','quantity','color', 'lineature_id','corner_id','dot_id','note','reason_id','super_p','quantum'
    ];

    public function clisheOrder()
    {
        return $this->belongsTo(ClisheOrder::class, 'clishe_order_id');
    }

    public function liniature()
    {
        return $this->hasOne(Liniature::class,'id','lineature_id');
    }

    public function corner()
    {
        return $this->hasOne(Corner::class,'id','corner_id');
    }

    public function dot()
    {
        return $this->hasOne(Dot::class,'id','dot_id');
    }

    public function reason()
    {
        return $this->hasOne(OrderReason::class,'id','reason_id');
    }

    public function resourceClishes()
    {
        return $this->hasMany(ResourceClishe::class, 'clishe_order_plate_id', 'id')->orderBy('sequence_number');
    }

    public function getXmlDataPlateAttribute()
    {
        return [
            "Screen_экспортXML" => [
                '_x2116_ОКВиД' => $this->clisheOrder->okvid_number,
                'номер_x0020_клише' => $this->sequence_number ?? 0,
                'Краска' => $this->color ?? 0,
                'линиатура' => $this->liniature->code ?? 0,
                'угол' =>  $this->corner->code ?? 0,
                'точка' => $this->dot->code ?? 0,
                'количество' =>  $this->quantity ?? 0,
                'ШиринаЗапечатки' =>  $this->clisheOrder->plate_width ?? 0,
                'Примечание' =>  $this->note ?? 0,
                'SuperP' => (int)  $this->super_p ?? 0,
                'Quantum2' =>  (int)  $this->quantum ?? 0,
                'ПричинаЗаказа' =>  $this->reason->name ?? 0,
            ]
        ];
    }

}
