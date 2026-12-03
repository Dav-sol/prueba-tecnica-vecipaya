<?php

use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $productosActivos = Producto::where('activo', 1)->count();

    $stockBajo = Producto::where('activo', 1)
        ->where('stock', '<=', 5)->count();

    $pedidosPendientes = Pedido::where('estado', 'pendiente')->count();

    $pedidosEntregados = Pedido::where('estado', 'entregado')->count();

    $ventas = Pedido::where('estado', 'entregado')->sum('total');

    $recientes = Pedido::orderBy('id', 'desc')->limit(5)->get();

    $pedidosEnPreparacion = Pedido::where('estado', 'en_preparacion')->count();

    $alertas = Producto::where('activo', 1)
        ->where('stock', '<=', 5)
        ->orderBy('stock')
        ->limit(5)
        ->get();

    return view('dashboard', compact(
        'productosActivos',
        'stockBajo',
        'pedidosPendientes',
        'pedidosEntregados',
        'ventas',
        'recientes',
        'pedidosEnPreparacion',
        'alertas'
    ));
});

Route::get('/productos', [ProductoController::class, 'index']);
Route::post('/productos', [ProductoController::class, 'store']);
Route::get('/productos/{id}/editar', [ProductoController::class, 'edit']);
Route::put('/productos/{id}', [ProductoController::class, 'update']);
Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);

Route::get('/pedidos', [PedidoController::class, 'index']);
Route::post('/pedidos', [PedidoController::class, 'store']);
Route::get('/pedidos/{id}', [PedidoController::class, 'show']);
Route::patch('/pedidos/{id}/estado', [PedidoController::class, 'updateEstado']);
