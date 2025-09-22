<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClisheOrderController;
use App\Http\Controllers\ClisheOrderPlateController;
use App\Http\Controllers\MacroOrderController;
use App\Http\Controllers\LayoutConstructorController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\ClisheMontageController;
use App\Http\Controllers\ResourceClisheController;

Route::middleware(['auth'])->prefix('macro-orders')->group(function () {
    Route::get('/', [MacroOrderController::class, 'index'])->name('macroOrders.index');
    Route::get('/{macroOrder}', [MacroOrderController::class, 'show'])->name('macroOrders.show');
    Route::get('/{macroOrder}/clishe-orders/{clisheOrder}', [ClisheOrderController::class, 'show'])->name('clisheOrders.show');
    Route::post('/create', [MacroOrderController::class, 'create'])->name('macroOrders.create');
});

Route::middleware(['auth'])->prefix('production')->group(function () {
    Route::get('macro-orders/', [ProductionController::class, 'index'])->name('production.macroOrders.index');
    Route::get('macro-orders/{macroOrder}', [ProductionController::class, 'macroShow'])->name('production.macroOrders.show');
    Route::get('macro-orders/{macroOrder}/clishe-orders/{clisheOrder}', [ProductionController::class, 'show'])->name('production.clisheOrders.show');
});

Route::middleware(['auth'])->prefix('clishe-order')->group(function () {
    Route::post('/update', [ClisheOrderController::class, 'update'])->name('clisheOrder.update');
    Route::post('/create', [ClisheOrderController::class, 'create'])->name('clisheOrder.create');
    Route::post('/sendApplication', [ClisheOrderController::class, 'sendApplication'])->name('clisheOrder.sendApplication');
    Route::post('/sendStreamInfo', [ClisheOrderController::class, 'sendStreamInfo'])->name('clisheOrder.sendStreamInfo');
    Route::post('/sendPlatesInfo', [ClisheOrderController::class, 'sendPlatesInfo'])->name('clisheOrder.sendPlatesInfo');
    Route::post('/sendPdf', [ClisheOrderController::class, 'sendPdf'])->name('clisheOrder.sendPdf');
    Route::get('/search', [ClisheOrderController::class, 'search'])->name('clisheOrder.search');
    Route::get('/areaByVendors', [ClisheOrderController::class, 'areaByVendors'])->name('clisheOrder.areaByVendors');
});

Route::middleware(['auth'])->prefix('clishe-montages')->group(function () {
    Route::post('/create', [ClisheMontageController::class, 'create'])->name('clisheMontages.create');
    Route::post('/update', [ClisheMontageController::class, 'update'])->name('clisheMontages.update');
    Route::post('/destroy', [ClisheMontageController::class, 'destroy'])->name('clisheMontages.destroy');
});

Route::middleware(['auth'])->prefix('resource-clishes')->group(function () {
    Route::post('/create', [ResourceClisheController::class, 'create'])->name('resourceClishes.create');
    Route::post('/createForCurrentOkvid', [ResourceClisheController::class, 'createForCurrentOkvid'])->name('resourceClishes.createForCurrentOkvid');
    Route::post('/update', [ResourceClisheController::class, 'update'])->name('resourceClishes.update');
    Route::post('/destroy', [ResourceClisheController::class, 'destroy'])->name('resourceClishes.destroy');
});


Route::middleware(['auth'])->prefix('clishe-order-plates')->group(function () {
    Route::post('/update', [ClisheOrderPlateController::class, 'update'])->name('clisheOrderPlates.update');
});

Route::get('/clishe/responsecolors', [ClisheOrderController::class, 'responseColors'])
    ->middleware('auth.basic');

Route::get('/clishe/getinfo', [ClisheOrderController::class, 'getInfo'])
    ->middleware('auth.basic');

Route::get('/clishe/getitem', [ClisheOrderController::class, 'getItem'])
    ->middleware('auth.basic');

Route::get('/clishe/status/response', [ClisheOrderController::class, 'responseStatus'])
    ->middleware('auth.basic');

Route::get('/clishe/writeOffPrevious', [ClisheOrderController::class, 'writeOffPrevious'])
    ->middleware('auth.basic');
    

Route::middleware(['auth'])->prefix('orders')->group(function () {
    Route::post('/saveOrder', [OrderController::class, 'saveOrder'])->name('order.saveOrder');
});

Route::post('/clishe/testapi',[ClisheOrderController::class, 'testApi'])->middleware('auth:api');

Route::middleware(['auth'])->prefix('order-item')->group(function () {
    Route::post('/update', [OrderItemController::class, 'update'])->name('orderItem.update');
    Route::post('/destroy', [OrderItemController::class, 'destroy'])->name('orderItem.destroy');
    Route::post('/create', [OrderItemController::class, 'create'])->name('orderItem.create');
});

Route::middleware(['auth'])->prefix('layout-constructor')->group(function () {
    Route::post('/create', [LayoutConstructorController::class, 'create'])->name('layoutConstructor.create');
    Route::post('/destroy', [LayoutConstructorController::class, 'destroy'])->name('layoutConstructor.destroy');
    Route::post('/update', [LayoutConstructorController::class, 'update'])->name('layoutConstructor.update');
});

Route::get('/preview-pdf', function () {
    $data = [
        'order' => \App\Models\ClisheOrder::with('order.items.item','plates','macroOrder.customer','vendor','status','repeatClisheOrder')->first(), // Тестовые данные
        'date' => now()->format('d.m.Y')
    ];
    
    return view('documents.application', $data); // Просто рендерим Blade
});

