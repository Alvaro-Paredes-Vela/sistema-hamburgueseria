<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CierreCaja;
use App\Models\Venta;
use Illuminate\Support\Facades\Auth;

class CierreCajaController extends Controller
{
    public function mostrar()
    {
        $hoy = today()->toDateString();

        // Ver si ya se hizo cierre hoy
        $cierre_existente = CierreCaja::where('fecha', $hoy)->first();

        if ($cierre_existente) {
            //return redirect()->route('pos')->with('error', '¡El cierre de caja de hoy ya fue realizado!');
        }

        $ventas = Venta::whereDate('created_at', $hoy)
            ->with('detalles.producto')
            ->orderBy('created_at', 'desc')
            ->get();

        $ventas_del_dia = $ventas->sum('total');
        $cantidad_tickets = $ventas->count();

        return view('cierre', compact('ventas', 'ventas_del_dia', 'cantidad_tickets', 'hoy'));
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'monto_apertura' => 'required|numeric|min:0',
            'monto_contado'  => 'required|numeric|min:0',
            'observaciones'  => 'nullable|string'
        ]);

        $hoy = today()->toDateString();
        $ventas = Venta::whereDate('created_at', $hoy)->sum('total');

        // Cálculo real: (apertura + ventas) debe coincidir con lo contado
        $total_esperado = $request->monto_apertura + $ventas;
        $diferencia = $request->monto_contado - $total_esperado;
        // empleado que inicio secion
        $usuario_id = Auth::id();

        CierreCaja::create([
            'fecha'           => $hoy,
            'monto_apertura'  => $request->monto_apertura,
            'ventas_del_dia'  => $ventas,
            'monto_contado'   => $request->monto_contado,
            'diferencia'      => $diferencia,
            'observaciones'   => $request->observaciones,
            'usuario_id'      => $usuario_id,
            'realizado_en'    => now(),
        ]);

        $mensaje = $diferencia == 0
            ? "¡Cierre perfecto! Todo cuadra."
            : "Cierre realizado. Diferencia: Bs. " . number_format($diferencia, 0);

        return redirect('/login')->with('success', $mensaje);
    }
}
