<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\InventarisController;

Route::get('/', function () {
    return redirect()->route('inventaris.index');
});

Route::resource('inventaris', InventarisController::class);
