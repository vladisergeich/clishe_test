<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{MacroOrder,ProductionReason, ClisheOrder,OrderReason,ClisheNote,Item, Order, Profile, Customer, ClisheOrderCondition, Designer,ClisheOrderStatus, ClisheOrderPlate,LayoutTemplate,Vendor,ShaftFormat,Liniature,Corner,Dot};
use Inertia\Inertia;

class ProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('ClisheDatabase/Production/Index', [
            'macroOrders' => MacroOrder::with('customer')->get(),
            'customers' => Customer::groupBy('inn')->get(), // Пагинация для снижения нагрузки
        ]);
    }

    public function macroShow(MacroOrder $macroOrder)
    {
        $firstClisheOrder = $macroOrder->clisheOrders()->where('clishe_request_date',null)->first();

        if (!$firstClisheOrder) {
            return back()->with('error', 'Нет связанных заказов на гравировку.');
        }

        return redirect()->route('production.clisheOrders.show', [
            'macroOrder' => $macroOrder->id,
            'clisheOrder' => $firstClisheOrder->id,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function show(MacroOrder $macroOrder, ClisheOrder $clisheOrder)
    {
        $clisheOrder->load([
            'condition',
            'plates.resourceClishes',
            'order',
            'profile',
            'layoutStreams',
            'shaftFormat',
            'status',
            'repeatClisheOrder',
            'layoutTemplate',
            'items.item',
            'montages',
        ]);

        return Inertia::render('ClisheDatabase/Production/Show', [
            'macroOrder' => $macroOrder->load('customer'),
            'customers' => Customer::groupBy('inn')->get(),
            'conditions' => ClisheOrderCondition::all(),
            'designers' => Designer::orderBy('name')->get(),
            'vendors' => Vendor::all(),
            'liniatures' => Liniature::all(),
            'corners' => Corner::all(),
            'profiles' => Profile::all(),
            'experimentItems' => Item::where('experiment',true)->get(),
            'dots' => Dot::orderBy('name')->get(),
            'reasons' => OrderReason::all(),
            'notes' => ClisheNote::all(),
            'formats' => ShaftFormat::orderBy('name')->get(),
            'layoutTemplates' => LayoutTemplate::orderBy('id')->get(),
            'statuses' => ClisheOrderStatus::all(),
            'clisheOrder' => $clisheOrder,
            'clisheOrders' => $macroOrder->clisheOrders->load([
                'condition',
                'plates.resourceClishes',
                'order',
                'items.item',
                'profile',
                'layoutStreams',
                'shaftFormat',
                'status',
                'repeatClisheOrder',
                'vendor',
                'designer',
                'layoutTemplate',
                'montages',
            ]),
        ]);
    }

    /**
     * Display the specified resource.
     */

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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
