
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return redirect()->route('equipment.index');
});

Route::resource('equipment', EquipmentController::class);

Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
    ->name('categories.destroy');
