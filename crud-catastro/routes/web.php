<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// ...existing code...
use App\Http\Controllers\PredioController;

Route::resource('predios', PredioController::class);
// ...existing code...<?php

