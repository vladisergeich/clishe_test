<?php

namespace App\Http\Controllers;

use App\Models\ClisheMontage;
use App\Models\ClisheOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ClisheMontageController extends Controller
{
    /**
     * Создать строку монтажа/демонтажа.
     */

    public function create(Request $request)
    {
        $clisheOrder = ClisheOrder::findOrFail($request->clisheOrder['id']);

        $lastSequence = ClisheMontage::where('clishe_order_id', $clisheOrder->id)->max('stream_number') ?? 0;
        
        $newMontage = ClisheMontage::create([
            'clishe_order_id' => $clisheOrder->id,
            'stream_number' => $lastSequence + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with([
            'message' => 'Строка добавлена',
            'engravingOrder' => $clisheOrder->load('montages'),
        ]);
    }

    /**
     * Обновить строку монтажа/демонтажа.
     */

    public function update(Request $request)
    {
        $montage = ClisheMontage::findOrFail($request->id);
        $montage->update($request->all());
        
        
        return back()->with([
            'message' => 'Секция обновлена',
        ]);
    }


    public function destroy(Request $request)
    {
        ClisheMontage::where('id', $request->montage['id'])->delete();

        return back()->with([
            'message' => 'Товар удален',
            'clisheOrder' => ClisheOrder::with('montages')
                ->findOrFail($request->clisheOrder['id']),
        ]);
    }
}
