<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')->get();

        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::all();

        return view('productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|max:100',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'id_categoria' => 'required|exists:categorias,id',
            'imagen' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('imagen')) {

            $imagen = $request->file('imagen');
        
            // Crear un nombre basado en el producto
            $nombre = Str::slug($datos['nombre'])
                    . '_' . uniqid()
                    . '.' . $imagen->extension();
        
            // Guardar la imagen
            $datos['ruta_imagen'] = $imagen->storeAs(
                'productos',
                $nombre,
                'public'
            );
        }

        unset($datos['imagen']);

        Producto::create($datos);

        return redirect()->route('productos.index');
    }

    public function show(Producto $producto)
    {
        return redirect()->route('productos.index');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::all();

        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'nombre' => 'required|max:100',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'id_categoria' => 'required|exists:categorias,id',
            'imagen' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('imagen')) {
            if ($producto->ruta_imagen) {
                Storage::disk('public')->delete($producto->ruta_imagen);
            }
            $datos['ruta_imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        unset($datos['imagen']);

        $producto->update($datos);

        return redirect()->route('productos.index');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->ruta_imagen) {
            Storage::disk('public')->delete($producto->ruta_imagen);
        }

        $producto->delete();

        return redirect()->route('productos.index');
    }
}