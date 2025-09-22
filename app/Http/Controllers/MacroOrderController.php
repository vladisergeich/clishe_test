<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{MacroOrder, ClisheOrder,Customer};
use Inertia\Inertia;

class MacroOrderController extends Controller
{
    public function index()
    {
        return Inertia::render('ClisheDatabase/MacroOrder/Index', [
            'macroOrders' => MacroOrder::with('customer')->get(),
            'customers' => Customer::groupBy('inn')->get(), // Пагинация для снижения нагрузки
        ]);
    }

    public function show($macroOrder)
    {
        $macro = MacroOrder::find($macroOrder);

        if (!$macro) {
            // мягкий редирект + флеш
            return redirect()
                ->route('macroOrders.index')
                ->with('error', 'Заказ не существует');
        }

        $firstClisheOrder = $macro->clisheOrders()->first();

        if (!$firstClisheOrder) {
            return redirect()
                ->route('clisheOrders.show')
                ->with('error', 'Нет связанных заказов на гравировку.');
        }

        return redirect()->route('clisheOrders.show', [
            'macroOrder'  => $macro->id,
            'clisheOrder' => $firstClisheOrder->id,
        ]);
    }

    

    public function create(Request $request)
    {
        $macroOrder = MacroOrder::create([
            'customer_id' => $request->customerId,
            'create_date' => now(),
        ]);

        $clisheOrder = ClisheOrder::create([
            'macro_order_id' => $macroOrder->id,
        ]);

        return redirect()->route('clisheOrders.show', [
            'macroOrder' => $macroOrder->id,
            'clisheOrder' => $clisheOrder->id,
        ]);
    }
}
