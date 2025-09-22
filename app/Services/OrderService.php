<?php

namespace App\Services;

use App\Models\{Order, ClisheOrder, Profile, Item, OrderItem, ItemVariation,ShaftFormat, Designer};
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\SOAP\SoapClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\NavisionService;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected $navService;

    public function __construct(NavisionService $navService)
    {
        $this->navService = $navService;

        $this->textOrientationMap = [
            0 => '40', 1 => '44', 2 => '46',
            3 => '42', 4 => '41', 5 => '47'
        ];

        $this->photometkaMap = [
            1 => 'A', 2 => 'B', 3 => 'C', 4 => 'D'
        ];
    }

    private function getWindingOption($orderData): string
    {
        $windingOption = $this->textOrientationMap[$orderData->text_orient] ?? '';

        if (isset($this->photometkaMap[$orderData->photometka])) {
            $windingOption .= $this->photometkaMap[$orderData->photometka];
        }

        return $windingOption;
    }

    public function saveOrder($request)
    {
        $orderData = $this->navService->getOrderData($request['orderNumber']);
        
        if (!$orderData) {
            return null;
        }

        // Запрашиваем только нужное поле ID (ускоряет запрос)
        $customerId = DB::connection('mdm')
            ->table('system_navision_customers')
            ->where('no', $orderData->customer_number)
            ->value('id');

        $commentsList = $orderData->ProdOrderCommentPage->ProdOrderCommentPage ?? [];

        $firstComment = is_array($commentsList) 
            ? reset($commentsList) 
            : $commentsList;
        // Обновляем/создаём заказ
        $order = Order::updateOrCreate(
            ['order_number' => $orderData->No],
            [
                'customer_id' => $customerId,
                'status' => $orderData->order_status ?? null,
                'support_manager_code' => $orderData->otv_men ?? null,
                'support_manager_name' => $orderData->otv_men_name ?? null,
                'print_machine_center' => $orderData->print_machine ?? null,
                'designer_code' => $orderData->otv_diz ?? null,
                'designer_name' => $orderData->designer_name ?? null,
                'comment' => $firstComment->Comment ?? null,
            ]
        );

        $itemsData = is_array($orderData->ProdOrderLine->Prod_Order_Line_List ?? []) 
                    ? $orderData->ProdOrderLine->Prod_Order_Line_List 
                    : [$orderData->ProdOrderLine->Prod_Order_Line_List];


                    $profileId = Profile::where('code', $itemsData[0]->Print_Standard ?? null)->value('id');

        $formatName = $orderData->format ?? null;

        if ($formatName && str_starts_with($formatName, 'V-')) {
            $formatName = preg_replace('/^V-/', 'VS-', $formatName);
        }

        $format = ShaftFormat::where('name', $formatName)->value('id');
        
        $printStep = $orderData->shagpechati ?? null;


        $designer = Designer::where('reduction',$orderData->otv_diz ?? null)->first();
        
        // Безопасно формируем примечание из первого элемента, если он есть
        $firstItem = $itemsData[0] ?? null;
        $brandRaw = $firstItem->Brand ?? null;
        $brand = ($brandRaw && $brandRaw !== 'ОТСУТСТВУЕТ') ? $brandRaw : null;
        $shortName = $firstItem->Short_Name ?? null;
        $noteText = trim(implode(' ', array_filter([$brand, $shortName])));

        $clisheOrder = ClisheOrder::updateOrCreate(
            [
                'macro_order_id' => $request['clisheOrder']['macro_order_id'],
                'sequence_number' => $request['clisheOrder']['sequence_number']
            ],
            [
                'profile_id' => $profileId,
                'order_id' => $order->id,
                'format_shaft_id' => $format,
                'material_width' => $orderData->Shirina1 ?? null,
                'stream_width' => $orderData->ShirRuch ?? null,
                'designer_id' => $designer->id ?? null,
                'print_step' => $printStep,
                'streams_quantity' => $orderData->KolvoRuch ?? null,
                'note' => $noteText,
                'fragments_in_circulation' => ($format && $printStep) ? $format / $printStep : null,
            ]
        );

        // Готовим массив для batch insert
        $itemsToInsert = [];
        $orderItemsToInsert = [];

        foreach ($itemsData as $itemData) {
            
            if (!isset($itemData->Design_Count) && !isset($itemData->Print_Standard) ) {
                continue;
            }

            if (str_starts_with($itemData->Item_No, 'ГП-ТЭ')) {
                continue;
            }

            $designCount = max(1, $itemData->Design_Count); // Минимум 1

            for ($i = 0; $i < $designCount; $i++) {
                $brandValue = $itemData->Brand ?? null;
                $item = Item::updateOrCreate(
                    ['code' => $itemData->Item_No, 'subspecies' => $i],
                    [
                        'description' => $itemData->Short_Name ?? null,
                        'category' => $itemData->Product_Category ?? null,
                        'brand' => $brandValue === 'ОТСУТСТВУЕТ' ? null : $brandValue,
                        'customer' => $customerId ? DB::connection('mdm')->table('system_navision_customers')->where('id', $customerId)->value('name') : null,
                        'sap_code' => $itemData->SAP_code ?? null,
                    ]
                );

                $orderItem = OrderItem::updateOrCreate(
                    [
                        'clishe_order_id' => $clisheOrder->id,
                        'item_id' => $item->id,
                    ],
                    ['streams_quantity' => $itemData->kolvor, 'width' => $itemData->shirinar ?? null]
                );
            }
        }

        


        return $clisheOrder;
    }

}
