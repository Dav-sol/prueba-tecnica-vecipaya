<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\DetallePedido;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;


class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('detalles')->get();

        $productos = Producto::where('activo', 1)
            ->where('stock', '>', 0)
            ->get();

        return view('pedidos', compact('pedidos', 'productos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cliente' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|integer|min:1|distinct',
            'productos.*.cantidad' => 'required|integer|min:1'
        ]);

        //rollback o commit
        DB::transaction(function () use ($datos) {
            $pedido = Pedido::create([
                'cliente' => $datos['cliente'],
                'direccion' => $datos['direccion'],
                'total' => 0,
                'estado' => 'pendiente'
            ]);
            $total = 0;
            foreach ($datos['productos'] as $item) {
                $cantidad = $item['cantidad'];

                $actualizados = Producto::where('id', $item['producto_id'])
                    ->where('activo', 1)
                    ->where('stock', '>=', $cantidad)
                    ->decrement('stock', $cantidad);

                if ($actualizados == 0) {
                    throw ValidationException::withMessages([
                        'productos' => 'Producto no disponble o stock insuficiente.'
                    ]);
                }

                $producto = Producto::findOrFail($item['producto_id']);
                $subtotal = $producto->precio * $cantidad;

                $pedido->detalles()->create([
                    'producto_id' => $producto->id,
                    'nombre_producto' => $producto->nombre,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio,
                    'subtotal' => $subtotal
                ]);

                $total += $subtotal;
            }

            $pedido->update([
                'total' => $total
            ]);
        });
        return redirect('/pedidos');
    }

    public function show($id)
    {
        $pedido = Pedido::with('detalles')->findOrFail($id);
        return view('detalle-pedido', compact('pedido'));
    }

    public function updateEstado(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);
        $datos = $request->validate([
            'estado' => 'required|in:pendiente,en_preparacion,en_camino,entregado,cancelado'
        ]);
        $transiciones = [
            'pendiente' => ['en_preparacion', 'cancelado'],
            'en_preparacion' => ['en_camino', 'cancelado'],
            'en_camino' => ['entregado'],
            'entregado' => [],
            'cancelado' => []
        ];

        DB::transaction(function () use ($id, $datos, $transiciones) {

            $pedido = Pedido::findOrFail($id);

            $estadoActual = $pedido->estado;

            $nuevoEstado = $datos['estado'];

            $permitidos = $transiciones[$estadoActual] ?? [];
            if (!in_array($nuevoEstado, $permitidos, true)) {

                throw ValidationException::withMessages([
                    'estado' => 'Transición de estado no permitida.'
                ]);
            }
            $actualizados = Pedido::where('id', $id)
                ->where('estado', $estadoActual)
                ->update([
                    'estado' => $nuevoEstado
                ]);
            if ($actualizados === 0) {
                throw ValidationException::withMessages([
                    'estado' => 'El estado del pedido ha cambiado.'
                ]);
            }
            if ($nuevoEstado === 'cancelado') {

                foreach ($pedido->detalles as $detalle) {

                    Producto::withTrashed()
                        ->where('id', $detalle->producto_id)
                        ->increment('stock', $detalle->cantidad);
                }
            }
        });
        return redirect('/pedidos/' . $id);

    }
}
