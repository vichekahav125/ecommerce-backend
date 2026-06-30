<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__ . '/api.php';
require __DIR__ . '/admin.php';

// Only serve the Vue frontend for GET requests that are not API/admin calls.
// This prevents API/JSON POSTs from being handled by the static fallback.
Route::get('/{any}', function () {
    return redirect('http://localhost:5174');
})->where('any', '.*')->middleware('web');


