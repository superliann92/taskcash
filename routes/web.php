<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MovimientoController;
Route::get('/',fn()=>redirect()->route('categorias.index'));
Route::resource('categorias',CategoriaController::class)->parameters(['categorias'=>'categoria'])->except(['show']);
Route::get('movimientos',[MovimientoController::class,'index'])->name('movimientos.index');
Route::get('/categorias', [CategoriaController::class, 'index'])
    ->name('categorias.index');