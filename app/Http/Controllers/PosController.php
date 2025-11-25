<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function nuevo()
    {
        return view('welcome');
    }

    public function index()
    {
        $categorias = Categoria::where('visible', true)->orderBy('nombre')->get();
        $categoria_id = request()->get('cat', $categorias->first()?->id ?? '');

        $productos = Producto::where('categoria_id', $categoria_id)
            ->where('disponible', true)
            ->orderBy('orden')
            ->get();

        $carrito = session('carrito', []);
        $total = collect($carrito)->sum('subtotal');

        // Cajero ficticio porque no hay login
        $cajero = session('cajero', 'Cajero General');

        return view('pos', compact('categorias', 'categoria_id', 'productos', 'carrito', 'total', 'cajero'));
    }

    public function agregar(Request $request)
    {
        $producto = Producto::findOrFail($request->producto_id);
        $carrito = session('carrito', []);

        $existe = false;
        foreach ($carrito as &$item) {
            if ($item['id'] == $producto->id) {
                $item['cantidad']++;
                $item['subtotal'] = $item['cantidad'] * $item['precio'];
                $existe = true;
                break;
            }
        }

        if (!$existe) {
            $carrito[] = [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'cantidad' => 1,
                'subtotal' => $producto->precio
            ];
        }

        session(['carrito' => $carrito]);
        return redirect()->route('pos');
    }

    public function quitar(Request $request)
    {
        $carrito = session('carrito', []);
        if ($carrito[$request->index]['cantidad'] > 1) {
            $carrito[$request->index]['cantidad']--;
            $carrito[$request->index]['subtotal'] = $carrito[$request->index]['cantidad'] * $carrito[$request->index]['precio'];
        } else {
            unset($carrito[$request->index]);
            $carrito = array_values($carrito);
        }
        session(['carrito' => $carrito]);
        return redirect()->route('pos');
    }

    public function eliminar(Request $request)
    {
        $carrito = session('carrito', []);
        unset($carrito[$request->index]);
        session(['carrito' => array_values($carrito)]);
        return redirect()->route('pos');
    }

    public function nuevaOrden()
    {
        session()->forget('carrito');
        return redirect()->route('pos');
    }

    public function cobrar()
    {
        $carrito = session('carrito', []);
        if (empty($carrito)) {
            return redirect()->route('pos');
        }

        $numero_ticket = (Venta::max('numero_ticket') ?? 0) + 1;
        $total = collect($carrito)->sum('subtotal');

        $venta = Venta::create([
            'numero_ticket' => $numero_ticket,
            'total'         => $total,
            'usuario_id'    => 1,
            'estado'        => 'pagada'
        ]);

        foreach ($carrito as $item) {
            VentaDetalle::create([
                'venta_id'        => $venta->id,
                'producto_id'     => $item['id'],
                'cantidad'        => $item['cantidad'],
                'precio_unitario' => $item['precio'],
                'subtotal'        => $item['subtotal']
            ]);
        }

        session()->forget('carrito');
        return redirect('/pos')->with('success', "¡Vendido! Ticket #$numero_ticket");
    }

    public function historial()
    {
        $ventas = Venta::with('detalles.producto')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        $total_dia = Venta::whereDate('created_at', today())->sum('total');
        $total_mes = Venta::whereMonth('created_at', now()->month)->sum('total');

        return view('historial_ventas', compact('ventas', 'total_dia', 'total_mes'));
    }
}
