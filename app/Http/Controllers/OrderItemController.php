<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{ClisheOrder,OrderItem};
use Inertia\Inertia;

class OrderItemController extends Controller
{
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
        $orderItem = OrderItem::create([
            'item_id' => $request->itemId,
            'clishe_order_id' => $request->clisheOrder['id'],
            'create_date' => now(),
        ]);

        return back()->with([
            'message' => 'Товар удален',
            'clisheOrder' => ClisheOrder::with('order','items.item')
                ->findOrFail($request->clisheOrder['id']),
        ]);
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
    public function show(string $id)
    {
        //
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
        $orderItem = OrderItem::findOrFail($request->id);
        $orderItem->update($request->all());
        
        
        return back()->with([
            'message' => 'Секция обновлена',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        OrderItem::where('id', $request->item['id'])->delete();

        return back()->with([
            'message' => 'Товар удален',
            'clisheOrder' => ClisheOrder::with('order','items.item')
                ->findOrFail($request->clisheOrder['id']),
        ]);
    }
}
