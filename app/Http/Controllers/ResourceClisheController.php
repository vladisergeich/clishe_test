<?php

namespace App\Http\Controllers;

use App\Models\{ClisheOrder, ClisheOrderPlate, ResourceClishe};
use Illuminate\Http\Request;

class ResourceClisheController extends Controller
{
    public function createForCurrentOkvid(Request $request)
    {
        $clisheOrder = ClisheOrder::with('plates')->findOrFail($request->clisheOrder['id']);

        $plates = $clisheOrder->plates->where('quantity', '>', 0);

        foreach ($plates as $plate) {
            $lastSequence = ResourceClishe::where('clishe_order_plate_id', $plate->id)->max('sequence_number') ?? 0;

            ResourceClishe::create([
                'clishe_order_plate_id' => $plate->id,
                'sequence_number' => $lastSequence + 1,
            ]);
        }

        return back()->with([
            'message' => 'Ресурсы добавлены для клише с количеством > 0',
            'clisheOrder' => $clisheOrder->load('plates.resourceClishes'),
        ]);
    }

    public function create(Request $request)
    {
        $plate = ClisheOrderPlate::findOrFail($request->plate_id);
        $lastSequence = ResourceClishe::where('clishe_order_plate_id', $plate->id)->max('sequence_number') ?? 0;

        $resource = ResourceClishe::create([
            'clishe_order_plate_id' => $plate->id,
            'sequence_number' => $lastSequence + 1,
        ]);

        return back()->with([
            'message' => 'Ресурс добавлен',
        ]);
    }

    public function update(Request $request)
    {
        $resource = ResourceClishe::findOrFail($request->id);
        $resource->update($request->all());

        return back()->with([
            'message' => 'Ресурс обновлен',
        ]);
    }

    public function destroy(Request $request)
    {
        ResourceClishe::where('id', $request->id)->delete();

        return back()->with([
            'message' => 'Ресурс удален',
        ]);
    }
} 