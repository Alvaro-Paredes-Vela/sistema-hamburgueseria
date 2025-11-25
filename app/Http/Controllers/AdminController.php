<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $categorias = Categoria::all();
        $productos = Producto::with('categoria')->orderBy('nombre')->get();
        return view('admin', compact('categorias', 'productos'));
    }

    public function crearCategoria(Request $request)
    {
        Categoria::create($request->only('nombre', 'color') + ['visible' => true]);
        return back()->with('success', 'Categoría creada');
    }

    public function crearProducto(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric',
            'categoria_id' => 'required',
            'foto' => 'nullable|image|max:7048'
        ]);

        $data = $request->only('nombre', 'precio', 'categoria_id');
        $data['disponible'] = true;
        $data['orden'] = 999;

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('productos', 'public'); // ← 'public' es clave
            $data['imagen'] = $path;
        }

        Producto::create($data);
        return back()->with('success', 'Producto creado');
    }

    public function eliminarProducto($id)
    {
        $producto = Producto::findOrFail($id);
        if ($producto->imagen) Storage::disk('public')->delete($producto->imagen);
        $producto->delete();
        return back()->with('success', 'Producto eliminado');
    }
}
