<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CatController;

Route::get('/', function () {
    return redirect()->route('cats.index');
});

Route::resource('cats', CatController::class);
