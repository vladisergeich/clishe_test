<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{Order,OrderItem,ClisheMontage,Profile,ClisheOrder,LayoutConstructor,ClisheOrderCondition,ClisheOrderPlate,MacroOrder,Customer,LayoutTemplate,ShaftFormat,Vendor,Designer,ClisheOrderStatus};


class ClisheOrder extends Model
{
    use HasFactory;
    protected $guarded = ['id','sequence_number'];

    protected $fillable = [
        'macro_order_id','layout_date','clishe_request_date','streams_on_plate','arrival_time','note','experiment','vendor_id','repeat_clishe_order_id','profile_id','layout_template_id','format_shaft_id', 'sequence_number','parameters','comments','layout_offsets','distance_cut','cuts','order_id','condition_id','designer_id','colors_quantity','clishe_request_user_id','clishe_quantity','arrival_date','status_id'
    ];

    protected $casts = [
        'parameters' => 'array',
        'comments' =>  'array',
        'layout_offsets' =>  'array',
        'distance_cut' =>  'array',
        'cuts' =>  'array',
    ];
    
    protected $appends = ['okvid_number'];

    public function getOkvidNumberAttribute()
    {
        return sprintf('%s-%02d', $this->macro_order_id, $this->sequence_number);
        
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class,'clishe_order_id','id')->orderBy('item_id');
    }

    public function montages()
    {
        return $this->hasMany(ClisheMontage::class,'clishe_order_id','id')->orderBy('stream_number');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function repeatClisheOrder()
    {
        return $this->belongsTo(ClisheOrder::class, 'repeat_clishe_order_id');
    }

    public function status()
    {
        return $this->hasOne(ClisheOrderStatus::class,'id','status_id');
    }

    public function macroOrder()
    {
        return $this->hasOne(MacroOrder::class,'id','macro_order_id');
    }

    public function vendor()
    {
        return $this->hasOne(Vendor::class,'id','vendor_id');
    }

    public function shaftFormat()
    {
        return $this->hasOne(ShaftFormat::class,'id','format_shaft_id');
    }

    public function designer()
    {
        return $this->hasOne(Designer::class,'id','designer_id');
    }

    public function requestUser()
    {
        return $this->hasOne(Designer::class,'id','clishe_request_user_id');
    }

    public function condition()
    {
        return $this->hasOne(ClisheOrderCondition::class,'id','condition_id');
    }

    public function layoutTemplate()
    {
        return $this->hasOne(LayoutTemplate::class,'id','layout_template_id');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class,'id','customer_id');
    }

    public function profile()
    {
        return $this->hasOne(Profile::class,'id','profile_id');
    }

    public function layoutStreams()
    {
        return $this->hasMany(LayoutConstructor::class,'clishe_order_id','id')->orderBy('stream_number');
    }

    public function plates()
    {
        return $this->hasMany(ClisheOrderPlate::class,'clishe_order_id','id')->orderBy('sequence_number');
    }

    function isAnyPlateFieldFilled(): int
    {
        return collect($this->plates)->contains(function ($plate) {
            return collect($plate)
                ->only(['lineature', 'corner', 'dot'])
                ->filter(fn($value) => filled($value))
                ->isNotEmpty();
        }) ? 1 : 0;
    }

    function getSumPlateField(): float
    {
        return round(($this->items->sum('streams_quantity')/$this->streams_on_plate) - ($this->clishe_quantity/$this->colors_quantity),1);
    }

    public function getPdfNameAttribute()
    {
        return  $this->vendor->code.'_'.$this->okvid_number.'_'.$this->order->order_number.'_'.$this->plate_width.'_'.mb_strlen($this->status->name).'_'.$this->shaftFormat->raport.'_'.$this->macroOrder->customer->no.'_'.$this->plates->count().'_'.$this->colors_quantity.'_'.($this->repeatClisheOrder->okvid_number ?? '').'_'.$this->isAnyPlateFieldFilled().'_'.$this->getSumPlateField().'.pdf';
    }
}
