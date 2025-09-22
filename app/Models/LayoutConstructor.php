<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{ClisheOrder, Item};

class LayoutConstructor extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    protected $fillable = [
        'clishe_order_id','item_id','stream_number','revers' 
    ];

    public function clisheOrder()
    {
        return $this->belongsTo(ClisheOrder::class, 'clishe_order_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function getXmlDataStreamsAttribute()
    {
        $orderNumber = $this->clisheOrder->order->order_number ?? '';
        $firstChar = strtoupper(substr($orderNumber, 0, 1)); // Берём первый символ и приводим к верхнему регистру
        
        $buyer = match($firstChar) {    
            'A' => 'Данафлекс-Алабуга',                      // A/a
            'N' => 'Данафлекс-НАНО',                         // N/n
            default => 'Данафлекс',                                   // Пусто, если не подходит
        };

        return [
            "Запрос_экспортXML" => [
                '_x2116_ОКВиД' => $this->clisheOrder->okvid_number ?? 0,
                '_x2116_ручья' => $this->stream_number ?? 0, 
                'Код_x0020_ГП' => $this->item->code ?? 0, 
                'Покупатель' => $buyer ?? 0, 
                'Папка' => $this->clisheOrder->order->order_number ?? 0, 
                'КрестыБлиды.Код' => $this->clisheOrder->layoutTemplate->code ?? 0, 
                'рапорт' => $this->clisheOrder->shaftFormat->raport ?? 0, 
                'Имя' => $this->clisheOrder->shaftFormat->name ?? 0, 
                'дисторсия' => $this->clisheOrder->shaftFormat->distortion ?? 0, 
                'Дизайнер.Код_x0020_Nav' => $this->clisheOrder->designer->reduction ?? 0, 
                'PhotoMarkactor' => (int) $this->clisheOrder->parameters['trimbox'] ?? 0, 
                'Статус_x0020_заказа' => $this->clisheOrder->status->code ?? 0, 
                'Профили.Стандарт_x0020_печати' => $this->clisheOrder->profile->code ?? 0,
                'Заказчик' => $this->clisheOrder->macroOrder->customer->no ?? 0,  
                'Название_x0020_заказа' => $this->clisheOrder->note ?? 0, 
                'Списан' => $this->clisheOrder->parameters['reversal'] ?? 0, 
                'КодГП' => 0,
                'ЧислоФоагментов' => $this->clisheOrder->streams_on_plate ?? 0, 
                'Состояние' => $this->clisheOrder->condition->name ?? 0, 
                'верстка-время' => now()->setTime(0, 0, 0)->format('Y-m-d\TH:i:s'),
                'ОСЗ.Код_x0020_Nav' => $this->clisheOrder->order->support_manager_code ?? 0, 
                'Поставщик.Код' => $this->clisheOrder->vendor->code ?? 0, 
                'Профили_1.Стандарт_x0020_печати' => $this->clisheOrder->profile->code ?? 0, 
                'Заявку_x0020_заполнил' => $this->clisheOrder->requestUser->name ?? 0, 
                'резерв' => $this->clisheOrder->parameters['without_cutting_marks'],
                'обрез_x0020_левый' => $this->clisheOrder->distance_cut['first'] ?? 0, 
                'обрез_x0020_правый' => $this->clisheOrder->distance_cut['second'] ?? 0, 
                'Рез-1' => $this->clisheOrder->cuts['first'] ?? 0, 
                'Рез-2' => $this->clisheOrder->cuts['second'] ?? 0, 
                'Оставить_x0020_оригинал' => $this->clisheOrder->layout_offsets['pdf'] ?? 0,
                'FA' => $this->clisheOrder->parameters['fa'] ?? 0, 
                'количество' => $this->order_item_streams->code ?? 0,
                'СтатусЗаказа' => $this->order_item_status->code ?? 0,
                'КоментДизайнера' => $this->clisheOrder->comments['designer_comment'] ?? 0,
                'CUT' => (int) $this->revers ?? 0, 
                'фотометки_x0020_CS' => (int) $this->clisheOrder->parameters['cs'] ?? 0, 
                'Kleit-LEN' => (int) $this->clisheOrder->parameters['glue_len'] ?? 0, 
                'Shirrels' => (int) $this->clisheOrder->parameters['wide_rails'] ?? 0, 
                'Conti' => (int) $this->clisheOrder->parameters['conti'] ?? 0, 
                'offset1' => (int) $this->clisheOrder->layout_offsets['first'] ?? 0, 
                'offset2' => (int) $this->clisheOrder->layout_offsets['second'] ?? 0, 
                'КолКрасок' => $this->clisheOrder->colors_quantity ?? 0, 
                'КолКлише' => $this->clisheOrder->clishe_quantity ?? 0, 
                'ШиринаПластины' => $this->clisheOrder->plate_width ?? 0, 
                'ПлощадьПластины' => ($this->clisheOrder?->plate_width*($this->clisheOrder->shaft_format?->raport+4)*$this->clisheOrder?->clishe_quantity/100) ?? 0, 
                'ДатаПрихода' => $this->clisheOrder->arrival_date ?? 0, 
                'ВремяПрихода' => $this->clisheOrder->arrival_time ?? 0, 
                'ДатаЗаявки' => $this->clisheOrder->clishe_request_date ?? 0, 
            ]
        ];
    }

    public function getOrderItemStatusAttribute()
    {

        $orderItem =  $this->clisheOrder->items
            ->firstWhere('item_id', $this->item_id);

        return $orderItem?->status ?? null;
    }

    
    public function getOrderItemStreamsAttribute()
    {
        $orderItem = $this->clisheOrder->items
            ->firstWhere('item_id', $this->item_id);

        return $orderItem ?? null;
    }

}
