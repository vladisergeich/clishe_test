<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Portal\User\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;


Route::post('/clishe/responsecolors', [ClisheOrderController::class, 'responseColors'])
    ->middleware('auth.basic');

Route::post('/clishe/getinfo', [ClisheOrderController::class, 'getInfo'])
    ->middleware('auth.basic');

Route::get('/clishe/getitem', [ClisheOrderController::class, 'getItem'])
    ->middleware('auth.basic');

Route::post('/clishe/status/response', [ClisheOrderController::class, 'responseStatus'])
    ->middleware('auth.basic');
