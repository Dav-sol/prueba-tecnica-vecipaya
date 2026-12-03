<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\Pedido;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoTest extends TestCase
{
    use RefreshDatabase;

    private function crearProducto($stock = 20)
    {
        return Producto::create([
            'nombre' => 'Arroz 1kg',
            'descripcion' => 'Producto de prueba',
            'categoria' => 'Granos',
            'precio' => 5000,
            'stock' => $stock,
            'activo' => 1
        ]);
    }

    private function crearPedido($producto)
    {
        $this->post('/pedidos', [
            'cliente' => 'Cliente de prueba',
            'direccion' => 'Calle 72',
            'productos' => [
                [
                    'producto_id' => $producto->id,
                    'cantidad' => 3
                ]
            ]
        ])->assertSessionHasNoErrors();

        return Pedido::firstOrFail();
    }

    // TEST 01 — Aislamiento.
    public function test_base_de_datos_prueba(): void
    {
        $this->assertEquals('sqlite', config('database.default'));

        $this->assertEquals(
            ':memory:',
            config('database.connections.sqlite.database')
        );
    }

    // TEST 02 — Registro correcto.
    public function test_registrar_pedido(): void
    {
        $producto = $this->crearProducto();
        $pedido = $this->crearPedido($producto);

        $this->assertDatabaseHas('pedidos', [
            'id' => $pedido->id,
            'total' => 15000,
            'estado' => 'pendiente'
        ]);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'stock' => 17
        ]);

        $this->assertDatabaseHas('detalle_pedidos', [
            'pedido_id' => $pedido->id,
            'producto_id' => $producto->id,
            'nombre_producto' => 'Arroz 1kg',
            'cantidad' => 3,
            'precio_unitario' => 5000,
            'subtotal' => 15000
        ]);
    }

    // TEST 03 — Atomicidad y rollback.
    public function test_stock_insuficiente(): void
    {
        $producto1 = $this->crearProducto(20);
        $producto2 = $this->crearProducto(2);

        $response = $this->post('/pedidos', [
            'cliente' => 'Cliente de prueba',
            'direccion' => 'Calle 72',
            'productos' => [
                [
                    'producto_id' => $producto1->id,
                    'cantidad' => 3
                ],
                [
                    'producto_id' => $producto2->id,
                    'cantidad' => 5
                ]
            ]
        ]);

        $response->assertSessionHasErrors('productos');

        $this->assertDatabaseCount('pedidos', 0);
        $this->assertDatabaseCount('detalle_pedidos', 0);

        $this->assertDatabaseHas('productos', [
            'id' => $producto1->id,
            'stock' => 20
        ]);

        $this->assertDatabaseHas('productos', [
            'id' => $producto2->id,
            'stock' => 2
        ]);
    }

    // TEST 04 — Transición inválida.
    public function test_transicion_invalida(): void
    {
        $producto = $this->crearProducto();
        $pedido = $this->crearPedido($producto);

        $response = $this->patch(
            "/pedidos/{$pedido->id}/estado",
            ['estado' => 'entregado']
        );

        $response->assertSessionHasErrors('estado');

        $this->assertDatabaseHas('pedidos', [
            'id' => $pedido->id,
            'estado' => 'pendiente'
        ]);
    }

    // TEST 05 — Cancelación y restitución.
    public function test_cancelar_pedido(): void
    {
        $producto = $this->crearProducto();
        $pedido = $this->crearPedido($producto);

        $response = $this->patch(
            "/pedidos/{$pedido->id}/estado",
            ['estado' => 'cancelado']
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pedidos', [
            'id' => $pedido->id,
            'estado' => 'cancelado',
            'total' => 15000
        ]);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'stock' => 20
        ]);

        $this->assertDatabaseCount('detalle_pedidos', 1);
    }

    // TEST 06 — Protección contra doble cancelación.
    public function test_doble_cancelacion(): void
    {
        $producto = $this->crearProducto();
        $pedido = $this->crearPedido($producto);

        $url = "/pedidos/{$pedido->id}/estado";

        $this->patch($url, [
            'estado' => 'cancelado'
        ])->assertSessionHasNoErrors();

        $this->patch($url, [
            'estado' => 'cancelado'
        ])->assertSessionHasErrors('estado');

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'stock' => 20
        ]);

        $this->assertDatabaseHas('pedidos', [
            'id' => $pedido->id,
            'estado' => 'cancelado'
        ]);
    }
}