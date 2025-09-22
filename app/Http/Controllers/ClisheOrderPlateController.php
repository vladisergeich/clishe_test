<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{ClisheOrder,ClisheOrderPlate};
use Inertia\Inertia;

class ClisheOrderPlateController extends Controller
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
        $clisheOrderPlate = ClisheOrderPlate::findOrFail($request->id);
        
        $clisheOrder = ClisheOrder::find($request->clishe_order_id);
        $clisheOrderPlate->update($request->all());
        
        
        return back()->with([
            'message' => 'Секция обновлена',
            'clisheOrder' => $clisheOrder->load('plates'),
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
