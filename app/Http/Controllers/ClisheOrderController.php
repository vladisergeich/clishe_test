<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{MacroOrder,ProductionReason, ClisheOrder,OrderReason,ClisheNote,Item, Order, Profile, Customer, ClisheOrderCondition, Designer,ClisheOrderStatus, ClisheOrderPlate,LayoutTemplate,Vendor,ShaftFormat,Liniature,Corner,Dot, OrderItem};
use Inertia\Inertia;
use App\Services\DocumentService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Arr;

class ClisheOrderController extends Controller
{
    protected $documentService;

    public function __construct(DocumentService $documentService)
    {
        $this->documentService = $documentService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $macroOrderId = $request->clisheOrder['macro_order_id'];
    
        $сlisheOrderOld = ClisheOrder::with(['items','plates'])
        ->where('macro_order_id', $macroOrderId)
        ->where('sequence_number',$request->clisheOrder['sequence_number'])
        ->first();
    
        $newSequenceNumber = (ClisheOrder::where('macro_order_id', $macroOrderId)->max('sequence_number') ?? 0) + 1;
    
        if ($request->type == 'repeat' && $lastClisheOrder) {

            $data = $сlisheOrderOld->toArray();
    
            // Убираем лишнее, чтобы не мешало вставке
            unset($data['id'], $data['created_at'], $data['updated_at']);
    
            // Заменяем только нужные поля
            $data['macro_order_id'] = $macroOrderId;
            $data['sequence_number'] = $newSequenceNumber;
            $data['repeat_clishe_order_id'] = $сlisheOrderOld->id;
            $data['status_id'] = 3;
            $data['condition_id'] = 1;
            $data['comments']['feedback_previous_order'] = $lastClisheOrder->comments['feedback'] ?? '';
            $data['comments']['designer_comment'] = '';
            $data['colors_quantity'] = null;
            $data['clishe_quantity'] = null;
            $data['arrival_date'] = null;
            $data['arrival_time'] = null;
            $data['clishe_request_date'] = null;
            $data['clishe_request_user_id'] = null;
            $data['comments']['feedback'] = '';
            $data['layout_date'] = null;
    
            $clisheOrder = ClisheOrder::create($data);

            // Скопировать позиции заказа (OrderItem) с заменой clishe_order_id и статусом 2
            $itemsToInsert = collect($сlisheOrderOld->items ?? [])->map(function ($item) use ($clisheOrder) {
                return [
                    'item_id' => $item->item_id,
                    'streams_quantity' => $item->streams_quantity,
                    'note' => $item->note,
                    'width' => $item->width,
                    'status_id' => 3,
                    'clishe_order_id' => $clisheOrder->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            })->values()->all();
            if (!empty($itemsToInsert)) {
                \App\Models\OrderItem::insert($itemsToInsert);
            }

            // Скопировать пластины (ClisheOrderPlate) с заменой clishe_order_id и reason_id = 5
            $platesToInsert = collect($сlisheOrderOld->plates ?? [])->map(function ($plate) use ($clisheOrder) {
                return [
                    'sequence_number' => $plate->sequence_number,
                    'clishe_order_id' => $clisheOrder->id,
                    'quantity' => $plate->quantity,
                    'color' => $plate->color,
                    'lineature_id' => $plate->lineature_id,
                    'corner_id' => $plate->corner_id,
                    'dot_id' => $plate->dot_id,
                    'note' => $plate->note,
                    'reason_id' => 4,
                    'super_p' => $plate->super_p,
                    'quantum' => $plate->quantum,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            })->values()->all();
            if (!empty($platesToInsert)) {
                ClisheOrderPlate::insert($platesToInsert);
            }
    
        } else {
            $payload = $сlisheOrderOld
            ? $сlisheOrderOld->only(['designer_id','vendor_id','layout_template_id'])
            : [];

            $payload['cuts'] = [
                'first' => $lastClisheOrder->cuts['first'] ?? '',
                'second' => $lastClisheOrder->cuts['second'] ?? '',
            ];

            $payload['distance_cut'] = [
                'first' => $lastClisheOrder->distance_cut['first'] ?? '',
                'second' => $lastClisheOrder->distance_cut['second'] ?? '',
            ];

            $payload['layout_offsets'] = [
                'first' => $lastClisheOrder->layout_offsets['first'] ?? '',
                'second' => $lastClisheOrder->layout_offsets['second'] ?? '',
                'pdf' => $lastClisheOrder->layout_offsets['pdf'] ?? false,
            ];


            $payload['parameters'] = [
                'fa' => $lastClisheOrder->parameters['fa'] ?? false,
                'cs' => $lastClisheOrder->parameters['cs'] ?? false,
                'glue_len' => $lastClisheOrder->parameters['glue_len'] ?? false,
                'trimbox' => $lastClisheOrder->parameters['trimbox'] ?? false,
                'reversal' => $lastClisheOrder->parameters['reversal'] ?? false,
                'without_cutting_marks' => $lastClisheOrder->parameters['without_cutting_marks'] ?? false,
                'wide_rails' => $lastClisheOrder->parameters['wide_rails'] ?? false,
            ];

            $payload['comments'] = [
                'feedback_previous_order' => $lastClisheOrder->comments['feedback'] ?? null,
            ];
            
            $clisheOrder = ClisheOrder::updateOrCreate(
                ['macro_order_id' => $macroOrderId, 'sequence_number' => $newSequenceNumber],
                $payload
            );
        }
    
        return redirect()->route('clisheOrders.show', [
            'macroOrder'   => $clisheOrder->macro_order_id,
            'clisheOrder'  => $clisheOrder->id,
        ])->with([
            'message'      => 'Дубль создан',
            'clisheOrder'  => $clisheOrder->load([
                'plates',
                'condition',
                'order',
                'items.item',
                'profile',
                'layoutStreams',
                'repeatClisheOrder'
            ]),
        ]);
    }

    public function areaByVendors(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $start = $validated['start_date'];
        $end = $validated['end_date'];

        $orders = ClisheOrder::with(['vendor','shaftFormat'])
            ->whereNotNull('layout_date')
            ->whereBetween('layout_date', [$start, $end])
            ->get();

        $byVendor = [];

        foreach ($orders as $order) {
            $vendorName = $order->vendor->name ?? 'Без поставщика';
            $plateWidth = $order->plate_width ?? 0;
            $raport = $order->shaftFormat->raport ?? 0;
            $clisheQty = $order->clishe_quantity ?? 0;

            $area = ($plateWidth && $clisheQty)
                ? ($plateWidth * ($raport + 4) * $clisheQty / 100)
                : 0;

            if (!isset($byVendor[$vendorName])) {
                $byVendor[$vendorName] = 0;
            }
            $byVendor[$vendorName] += $area;
        }

        $result = collect($byVendor)
            ->map(fn($sum, $vendor) => ['vendor' => $vendor, 'area' => round($sum, 2)])
            ->values();

        return response()->json(['data' => $result]);
    }

    /**
     * Отправляет информацию о потоках в виде XML на внешний сервис
     * 
     * @param Request $request Входящий HTTP запрос с ID заказа
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendStreamInfo(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer|exists:clishe_orders,id'
        ]);

        $clisheOrder = ClisheOrder::with('layoutStreams', 'order','items.item')->findOrFail($validated['id']);

        $requests = $clisheOrder->layoutStreams->pluck('xml_data_streams.Запрос_экспортXML')->toArray();
        
        $xmlData = ['Запрос_экспортXML' => $requests];

        $xmlStreams = $this->documentService->generateXml($xmlData, 'FLEXOVerst');

        try {
            $response = Http::timeout(30)
                ->retry(3, 1000)
                ->attach(
                    'attachment', 
                    $xmlStreams,
                    'FLEXOVerst.xml',
                    ['Content-Type' => 'application/xml']
                )
                ->post('http://10.10.40.94:4415/ws/EskoVerstFlexo');

            $response->throw();

            $clisheOrder->update([
                'layout_date' => now()->format('Y-m-d')
            ]);

            return back()->with([
                'message' => 'Информация по потокам успешно отправлена',
                'clisheOrder' => $clisheOrder,
            ]);

        } catch (\Exception $e) {
            \Log::error('Ошибка при отправке XML: ' . $e->getMessage(), [
                'order_id' => $clisheOrder->id,
                'exception' => $e
            ]);

            return back()->withErrors([
                'message' => 'Произошла ошибка при отправке данных: ' . $e->getMessage()
            ]);
        }
    }

    public function testApi(Request $request)
    {
            \Log::error('Данные получены: ' . 'Заказ'. $request['Prod_Order_No']);

            return 'ok';
    }

    public function sendPlatesInfo(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer|exists:clishe_orders,id'
        ]);

        $clisheOrder = ClisheOrder::with('plates', 'order','items.item')->findOrFail($validated['id']);

        $requests = $clisheOrder->plates->pluck('xml_data_plate.Screen_экспортXML')->toArray();
        
        $xmlData = ['Screen_экспортXML' => $requests];

        $xmlPlatess = $this->documentService->generateXml($xmlData, 'ScreenFlexo');

        try {
            $response = Http::timeout(30)
                ->retry(3, 1000)
                ->attach(
                    'attachment', 
                    $xmlPlatess,
                    'ScreenFlexo.xml', 
                    ['Content-Type' => 'application/xml']
                )
                ->post('http://10.10.40.94:4415/ws/EskoScreenFlexo');

            $response->throw();

            return back()->with([
                'message' => 'Информация по потокам успешно отправлена',
                'clisheOrder' => $clisheOrder,
            ]);

        } catch (\Exception $e) {
            \Log::error('Ошибка при отправке XML: ' . $e->getMessage(), [
                'order_id' => $clisheOrder->id,
                'exception' => $e
            ]);

            return back()->withErrors([
                'message' => 'Произошла ошибка при отправке данных: ' . $e->getMessage()
            ]);
        }
    }

    public function sendPdf(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer|exists:clishe_orders,id'
        ]);
    
        $clisheOrder = ClisheOrder::with('repeatClisheOrder','order','items.item','plates.liniature','macroOrder.customer','vendor','shaftFormat','profile','requestUser','plates.corner','plates.dot')->findOrFail($validated['id']);
    
        $pdfData = [
            'order' => $clisheOrder,
            'date' => now()->format('d.m.Y')
        ];
        
        $pdf = $this->documentService->generatePdf('documents.application', $pdfData);
    
        $response = Http::attach('attachment', $pdf , $clisheOrder->pdf_name) 
        ->post('http://10.10.40.94:4415/ws/EskoPdfFlexo');

        $clisheOrder->update([
            'clishe_request_date' => now(),
        ]);
    
    
        return back()->with([
            'message' => 'Заявка успешно отправлена',
            'clisheOrder' => $clisheOrder,
        ]);
    }


    public function responseColors(Request $request)
    {
        $request = json_decode($request['inks']);
    
        $clisheOrder = ClisheOrder::where('macro_order_id', $request->macro)
                                  ->where('sequence_number', $request->okvid)
                                  ->first();
    
        if (!$clisheOrder) {
            return response()->json(['error' => 'Order not found'], 404);
        }
    
        $clisheOrder->plate_width = $request->shirplast;
        $clisheOrder->save();
    
        foreach ($request->Colors as $color) {
            $payload = [
                'color' => $color->ink,
            ];

            if ($clisheOrder->status_id == 1) {
                $payload['reason_id'] = 1;
            } elseif ($clisheOrder->status_id == 2 || $clisheOrder->status_id == 3) {
                $payload['reason_id'] = 4;
            } elseif ($clisheOrder->status_id == 4) {
                $payload['reason_id'] = 3;
            }
    
            ClisheOrderPlate::updateOrCreate(
                [
                    'clishe_order_id'  => $clisheOrder->id,
                    'sequence_number'  => $color->num,
                ],
                $payload
            );
        }
    
        return response()->json(['success' => true]);
    }

    public function getInfo(Request $request)
    {
        $request = json_decode($request['data']);

        $clisheOrder = ClisheOrder::with('layoutStreams', 'order','items.item','plates')->where('macro_order_id', $request->macro)
                                 ->where('sequence_number', $request->okvid)
                                 ->first();

        $requests = $clisheOrder->layoutStreams->pluck('xml_data_streams.Запрос_экспортXML')->toArray();

        $xmlData = ['Запрос_экспортXML' => $requests];

        $xmlStreams = $this->documentService->generateXml($xmlData, 'ScreenFlexo');


        $requests = $clisheOrder->plates->pluck('xml_data_plate.Screen_экспортXML')->toArray();
        
        $xmlData = ['Screen_экспортXML' => $requests];

        $xmlPlatess = $this->documentService->generateXml($xmlData, 'ScreenFlexo');


        try {
            $response = Http::timeout(30)
                ->retry(3, 1000)
                ->attach(
                    'attachment', 
                    $xmlStreams,
                    'FLEXOVerst.xml', 
                    ['Content-Type' => 'application/xml']
                )
                ->attach(
                    'attachment', 
                    $xmlPlatess,
                    'ScreenFlexo.xml', 
                    ['Content-Type' => 'application/xml']
                )
                ->post('http://10.10.40.94:4415/ws/EskoGetInf');

            $response->throw();

            return back()->with([
                'message' => 'Информация по потокам успешно отправлена',
                'clisheOrder' => $clisheOrder,
            ]);

        } catch (\Exception $e) {
            \Log::error('Ошибка при отправке XML: ' . $e->getMessage(), [
                'order_id' => $clisheOrder->id,
                'exception' => $e
            ]);

            return back()->withErrors([
                'message' => 'Произошла ошибка при отправке данных: ' . $e->getMessage()
            ]);
        }
    }

    public function getItem(Request $request)
    {
        $request = json_decode($request['data']);

        $item = Item::with('lastOkvid')->where('code', $request->gp)->first();

        $requests = [
            '_x2116_ОКВиД' => $item->lastOkvid[0]->okvid_number,
            'GP' => $item->code,
        ];

        $xmlData = ['Screen_экспортXML' => $requests];

        $xmlOkvid = $this->documentService->generateXml($xmlData, 'GP-OKViD');

        try {
            $response = Http::timeout(30)
                ->retry(3, 1000)
                ->attach(
                    'attachment', 
                    $xmlOkvid,
                    'GP-OKViD.xml', 
                    ['Content-Type' => 'application/xml']
                )
                ->post('http://10.10.40.94:4415/ws/EskoGetItem');

            $response->throw();

            return back()->with([
                'message' => 'Информация по товару успешно отправлена',
                'clisheOrder' => $clisheOrder,
            ]);

        } catch (\Exception $e) {

            return back()->withErrors([
                'message' => 'Произошла ошибка при отправке данных: ' . $e->getMessage()
            ]);
        }
    }

    public function responseStatus(Request $request)
    {
        $okvid = json_decode($request['okvid']);
        $status = json_decode($request['status']);

        $clisheOrder = ClisheOrder::where('macro_order_id', $okvid->macro)
        ->where('sequence_number', (int) $okvid->okvid)
        ->first();

        $orderCondition = ClisheOrderCondition::where('name',$status->status)->first();

        if ($orderCondition) {
            $clisheOrder->condition_id = $orderCondition->id;
            $clisheOrder->save();
        }

        return 'Статус изменен';
    }

    public function writeOffPrevious(Request $request)
    {
        $okvid = json_decode($request['okvid']);

        $clisheOrders = ClisheOrder::where('macro_order_id', $okvid->macro)
        ->where('sequence_number','<', (int) $okvid->okvid)
        ->get();

        foreach ($clisheOrders as $clisheOrder) {
            $clisheOrder->condition_id = 3;
            $clisheOrder->save();
        }

        return 'Статус изменен';
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(MacroOrder $macroOrder, ClisheOrder $clisheOrder)
    {
        $clisheOrder->load([
            'condition',
            'plates',
            'order',
            'profile',
            'layoutStreams',
            'shaftFormat',
            'status',
            'repeatClisheOrder',
            'layoutTemplate',
            'items.item'
        ]);

        return Inertia::render('ClisheDatabase/ClisheOrder/Show', [
            'macroOrder' => $macroOrder->load('customer'),
            'customers' => Customer::groupBy('inn')->get(),
            'conditions' => ClisheOrderCondition::all(),
            'designers' => Designer::orderBy('name')->get(),
            'vendors' => Vendor::all(),
            'liniatures' => Liniature::all(),
            'corners' => Corner::all(),
            'profiles' => Profile::all(),
            'experimentItems' => Item::where('experiment',true)->get(),
            'dots' => Dot::all(),
            'reasons' => OrderReason::all(),
            'notes' => ClisheNote::all(),
            'formats' => ShaftFormat::orderBy('name')->get(),
            'layoutTemplates' => LayoutTemplate::orderBy('id')->get(),
            'statuses' => ClisheOrderStatus::all(),
            'clisheOrder' => $clisheOrder,
            'clisheOrders' => $macroOrder->clisheOrders->load([
                'condition',
                'plates',
                'order',
                'items.item',
                'profile',
                'layoutStreams',
                'shaftFormat',
                'status',
                'repeatClisheOrder',
                'vendor',
                'designer',
                'layoutTemplate'
            ]),
        ]);
    }

    public function search(Request $request)
    {
        $search = (string) $request->query('search', '');
        $mode   = (string) $request->query('mode', 'batch');
    
        if (mb_strlen($search) < 3) {
            return response()->json([
                'data'   => [],
                'search' => $search,
                'mode'   => $mode,
            ]);
        }
    
        $results = $this->performSearch($search, $mode);
    
    
        return response()->json([
            'data'   => $results,
            'search' => $search,
            'mode'   => $mode,
        ]);
    }
    
    protected function performSearch(string $query, string $mode)
    {
        // Для PostgreSQL — используем ILIKE
        $like = '%' . str_replace(['%','_'], ['\\%','\\_'], $query) . '%';
    
        switch ($mode) {
            // По ГП (по коду номенклатуры)
            case 'product':
                // Найдём ClisheOrder'ы, у которых в заказе есть позиции с Item.code ILIKE
                return \App\Models\ClisheOrder::query()
                    ->whereHas('items.item', function ($q) use ($like) {
                        $q->where('code', 'ILIKE', $like);
                    })
                    ->with(['order',
                    'condition',
                    'status',
                    'vendor',
                    'designer',
                    'layoutTemplate',
                    'profile'
                    ])
                    ->orderByDesc('id')
                    ->limit(50)
                    ->get();
    
            // По партии (по номеру заказа/партии)
            case 'batch':
            default:
                return \App\Models\ClisheOrder::query()
                    ->whereHas('order', function ($q) use ($like) {
                        $q->where('order_number', 'ILIKE', $like);
                    })
                    ->with(['order',
                    'condition',
                    'status',
                    'vendor',
                    'designer',
                    'layoutTemplate',
                    'profile'
                    ])
                    ->orderByDesc('id')
                    ->limit(50)
                    ->get();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $clisheOrder = ClisheOrder::findOrFail($request->id);
        $clisheOrder->update($request->all());

        return back()->with([
            'message' => 'Updated successfully',
            'clisheOrder' => $clisheOrder,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
