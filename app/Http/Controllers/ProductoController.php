<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * 1. READ (Listar todo)
     * Responde a: GET /api/productos
     */
    public function index()
    {
        // Trae todos los productos de la base de datos
        $productos = Producto::all();
        
        // Los devuelve a Vue en un JSON con código 200 (OK)
        return response()->json($productos, 200);
    }

    /**
     * 2. CREATE (Guardar uno nuevo)
     * Responde a: POST /api/productos
     */
    public function store(Request $request)
    {
        // Validamos que los datos que vienen de Vue cumplan con los requisitos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        // Creamos el producto en la base de datos con lo que mandó el usuario
        $producto = Producto::create($request->all());

        // Devolvemos el producto creado con código 201 (Creado con éxito)
        return response()->json($producto, 201);
    }

    /**
     * 3. UPDATE (Editar uno existente)
     * Responde a: PUT /api/productos/{id}
     */
    public function update(Request $request, Producto $producto)
    {
        // Validamos los nuevos datos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        // Actualizamos el producto con los nuevos datos
        $producto->update($request->all());

        // Devolvemos el producto ya editado con código 200 (OK)
        return response()->json($producto, 200);
    }

    /**
     * 4. DELETE (Eliminar)
     * Responde a: DELETE /api/productos/{id}
     */
    public function destroy(Producto $producto)
    {
        // Eliminamos el producto de la base de datos
        $producto->delete();

        // Devolvemos una respuesta vacía con código 204 (No Content / Eliminado con éxito)
        return response()->json(null, 204);
    }
}