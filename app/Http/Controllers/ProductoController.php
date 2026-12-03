<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    //
    public function index(request $request)
    {
        $productos=producto::all();
        $buscar = $request->query('buscar');
        $productos = Producto::where(
            'nombre', 'like', '%' . $buscar . '%'
        )->get();        

        return view ('productos', compact ('productos'));

    }

    public function store (Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'categoria' => 'required|string|max:255',
            'precio' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'activo' => 'required|boolean'
        ]);
        Producto::create($datos);
        return redirect('/productos');
    }

    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        
        return view('editar-producto', compact('producto'));
    }

    public function update(Request $request, $id)
    {
    // 1. Buscar el producto por su ID.
    $producto=Producto::findOrFail($id);
    // 2. Validar los datos recibidos.
    $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'categoria' => 'required|string|max:255',
            'precio' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'activo' => 'required|boolean'
        ]);
    // 3. Actualizar el producto.
    $producto->update($datos);
    // 4. Redirigir al listado.
    return redirect('/productos');
    }

    public function destroy($id)
{
    // 1. Buscar el producto.
    $producto=Producto::findOrFail($id);
    // 2. Eliminar el producto.
    $producto->delete();
    // 3. Redirigir al listado.
    return redirect('/productos');
}
}

