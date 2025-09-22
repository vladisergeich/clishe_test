<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" >
    <title>Заявка на флексоформу</title>
    <style>
        @page {
            margin: 10px;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
        }

        .title {
            font-weight: 400;
            font-size: 11px;
            color: #334155;
            vertical-align: middle;
        }

        .value-table {
            font-weight: 400;
            font-size: 10px;
            color: #334155;
            vertical-align: middle;
        }

        .header-title {
            font-weight: 600;
            font-size: 22px;
            color: #334155;
        }
        .value {
            font-weight: 600;
            font-size: 16px;
            color: #334155;
            vertical-align: middle;
        }

        .value-lg {
            font-weight: 400;
            font-size: 12px;
            color: #334155;
            vertical-align: middle;
        }

        .title-table {
            font-weight: 400;
            font-size: 12px;
            line-height: 16px;
            color: #334155;
            vertical-align: middle;
        }

        .header, .footer {

        }
        .section-title {
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 5px;
        }
        .info-table, .ink-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .info-table td, .ink-table th, .info-table th, .ink-table td {
            border: 1px solid #94A3B8;
            padding: 1px;
        }
        
        .ink-table th {
            background-color: #F1F5F9;
        }

        .info-table th {
            background-color: #F1F5F9;
        }

        .input_value {
            padding: 5px;
            background: #FFFFFF;
            border: 1px solid #475569;
            border-radius: 4px;
            vertical-align: middle;
            display: inline-block;
            width: 135px;
            height: 16px;
        }

    </style>
</head>
<body>

    <div class="header">
        <div style="display: block;">
            <span style="font-size: 18px; color: #334155;">ОКВИД: {{$order->okvid_number}} / ПАРТИЯ: {{$order->order->order_number}}</span>
        </div>
        <div style="display: block; padding: 5px; border: 1px solid #475569; border-radius: 6px; width: 400px; margin-top: 10px;">
            <div style="display: inline-block; margin-right: 10px;">
                <span style="font-size: 15px; color: #334155;">Дата заявки:</span>
                <span style="font-size: 16px; color: #334155;">
                    {{ $order->clishe_request_date ? date('d.m.Y', strtotime($order->clishe_request_date)) : now()->format('d.m.Y') }}
                </span>
            </div>
            <div style="display: inline-block;">
                <span style="font-size: 15px; color: #334155;">Дата доставки:</span>
                <span style="font-size: 16px; color: #334155;">
                    {{ $order->arrival_date ? date('d.m.Y', strtotime($order->arrival_date)) : '' }}
                </span>
            </div>
        </div>
        <div style="display: block; margin-top: 15px; border-bottom: 1px solid #3B82F6; padding-bottom: 6px; padding-top: 6px;">
            <div style="display: inline-block; margin-right: 10px;">
                <img width="100" height="18" alt="" src="data:image/jpeg;base64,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">
            </div>
            <div style="display: inline-block;">
                <span style="font-size: 14px;">ЗАЯВКА НА ИЗГОТОВЛЕНИЕ ФЛЕКСОФОРМ</span>
            </div>
        </div> 
        <div style="display: block; width: 100%; padding-bottom: 5px; border-bottom: 1px solid #3B82F6;">
            <div style="display: inline-block; width: 28%; vertical-align: top;">
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Покупатель:</span>
                    <span class="value-lg">
                        @php
                            $code = $order->order->order_number;
                            if (str_starts_with($code, 'A')) {
                                echo 'Данафлекс-Алабуга';
                            } elseif (str_starts_with($code, 'N')) {
                                echo 'Данафлекс-НАНО';
                            } elseif (preg_match('/^\d/', $code)) {
                                echo 'Данафлекс';
                            }
                        @endphp
                    </span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Поставщик:</span>
                    <span class="value-lg">{{$order->vendor->name ?? ''}}</span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Статус:</span>
                    <span class="value-lg">{{$order->status->name ?? ''}}</span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Повтор с:</span>
                    <span class="value-lg">{{$order->repeatClisheOrder->okvid_number ?? ''}}</span>
                </div>
            </div>
            <div style="display: inline-block; width: 19%; vertical-align: top;">
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Формат/дист:</span>
                    <span class="value-lg">{{$order->shaftFormat->name ?? ''}}/{{$order->shaftFormat->distortion ?? ''}}</span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Техпроцесс:</span>
                    <span class="value-lg">{{$order->macroOrder->vendor->name ?? ''}}</span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Линиатура:</span>
                    <span class="value-lg">{{$order->profile->lineature ?? ''}}</span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Полимер::</span>
                    <span class="value-lg">{{$order->repeatClisheOrder->okvid_number ?? ''}}</span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Вывод:</span>
                    <span class="value-lg">{{$order->profile->print_type ?? ''}}</span>
                </div>
            </div>
            <div style="display: inline-block; width: 19%; vertical-align: top;">
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Ширина:</span>
                    <span class="value-lg">{{$order->plate_width}} мм</span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Высота:</span>
                    <span class="value-lg">
                        {{ $order->shaftFormat && $order->shaftFormat->raport && $order->shaftFormat->distortion
                            ? round(($order->shaftFormat->raport * $order->shaftFormat->distortion + 4) / 100)
                            : '' }} мм
                    </span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Красок:</span>
                    <span class="value-lg">{{$order->colors_quantity ?? ''}}</span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Клише:</span>
                    <span class="value-lg">{{$order->clishe_quantity ?? ''}}</span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px;">
                    <span class="title">Заполнил(а):</span>
                    <span class="value-lg">{{$order->requestUser->name ?? ''}}</span>
                </div>
            </div>
            <div style="display: inline-block; vertical-align: top;">
                <div style="display: flex; gap: 15px; margin-top: 10px; justify-content: flex-end;">
                    <span class="title">S клише факт:</span>
                    <span class="input_value"></span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px; justify-content: flex-end;">
                    <span class="title">Внутр. № поставщика:</span>
                    <span class="input_value"></span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px; justify-content: flex-end;">
                    <span class="title">Изготовил:</span>
                    <span class="input_value"></span>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 5px; justify-content: flex-end;">
                    <span class="title">Проверил:</span>
                    <span class="input_value"></span>
                </div>
            </div>
        </div>     
        <div style="display: flex; gap: 15px;">
            <span class="title">Комментарий: </span>
            <span class="value-lg">{{ $order->comments['clishe_comment'] }}</span>
        </div>
    </div>

    <div style="margin-top: 5px">
        <table class="info-table" style="margin-top: 5px; font-size: 10px;">
            <thead>
                <tr>
                    <th class="title-table" >Код ГП</th>
                    <th class="title-table" >Заказчик</th>
                    <th class="title-table" >Категория</th>
                    <th class="title-table" >Бренд</th>
                    <th class="title-table" >Название</th>
                    <th class="title-table" >Примечание</th>
                    <th class="title-table" >К-во</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td style="padding: 2; line-height: 1; text-align: center;" class="value-table" >{{$item->item->code}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$item->item->customer}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$item->item->category}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$item->item->brand}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$item->item->description}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$item->note}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$item->streams_quantity}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 2px">
        <table class="ink-table" style="margin-top: 10px; font-size: 10px;">
            <thead>
                <tr>
                    <th class="title-table">№</th>
                    <th class="title-table">К-во</th>
                    <th class="title-table">Краска</th>
                    <th class="title-table">Линиатура</th>
                    <th class="title-table">Угол</th>
                    <th class="title-table">Точка</th>
                    <th class="title-table">SP+</th>
                    <th class="title-table">Q2%</th>
                    <th class="title-table">Примечание</th>
                    <th class="title-table">Причина</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->plates as $plate)
                    <tr>
                        <td style="padding: 2; line-height: 1; text-align: center;" class="value-table">{{$plate->sequence_number}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$plate->quantity}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$plate->color}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$plate->liniature->name ?? ''}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$plate->corner->name ?? ''}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$plate->dot->name ?? ''}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table"><input style="vertical-align: middle;" type="checkbox" value="" {{($plate->super_p == 1 ? 'checked' : '')}}></td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table"><input style="vertical-align: middle;" type="checkbox" value="" {{($plate->quantum == 1 ? 'checked' : '')}}></td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$plate->note}}</td>
                        <td style="padding: 2; line-height: 1;  text-align: center;" class="value-table">{{$plate->reason->name ?? ''}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
