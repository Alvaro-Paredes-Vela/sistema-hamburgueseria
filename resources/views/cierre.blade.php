<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cierre de Caja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: #000;
            color: white;
            font-family: 'Courier New', monospace;
        }

        .glass {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(251, 146, 60, 0.4);
        }

        .fondo-epico {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.8)), url('https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=1920&q=95') center/cover fixed;
        }
    </style>
</head>

<body class="min-h-screen fondo-epico flex items-center justify-center p-4">

    <div class="w-full max-w-md glass rounded-2xl shadow-2xl overflow-hidden">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-orange-600 to-yellow-600 p-5 text-center">
            <h1 class="text-3xl font-black">CIERRE DE CAJA</h1>
            <p class="text-xl opacity-90">{{ today()->format('d/m/Y') }}</p>
        </div>

        <div class="p-6 space-y-6">

            <!-- RESUMEN DE VENTAS -->
            <div class="text-center bg-white/5 rounded-xl p-4">
                <p class="text-sm text-orange-300 uppercase tracking-wider">Ventas del día</p>
                <p class="text-5xl font-black text-yellow-400 mt-2">
                    Bs. {{ number_format($ventas_del_dia, 0) }}
                </p>
                <p class="text-sm text-gray-400 mt-2">{{ $cantidad_tickets }}
                    ticket{{ $cantidad_tickets == 1 ? '' : 's' }}</p>
            </div>

            <!-- FORMULARIO COMPLETO -->
            <form action="{{ route('cierre.guardar') }}" method="POST">
                @csrf

                <div class="space-y-6">

                    <!-- MONTO DE APERTURA – MANUAL Y OBLIGATORIO -->
                    <div>
                        <label class="block text-lg font-bold text-cyan-400 text-center mb-2">
                            Monto de apertura (plata que dejaste al abrir)
                        </label>
                        <input type="number" name="monto_apertura" required step="1" value=""
                            class="w-full text-center text-4xl font-black bg-cyan-900/30 border-3 border-cyan-500 rounded-xl py-5 focus:border-cyan-300 outline-none"
                            placeholder="500" autofocus>
                        <p class="text-xs text-cyan-300 text-center mt-2">Ej: 300, 500, 1000, 2000...</p>
                    </div>

                    <!-- MONTO CONTADO -->
                    <div>
                        <label class="block text-lg font-bold text-yellow-400 text-center mb-2">
                            ¿Cuánto contaste al final del día?
                        </label>
                        <input type="number" name="monto_contado" required step="1"
                            class="w-full text-center text-5xl font-black bg-white/10 border-3 border-yellow-500 rounded-xl py-5 focus:border-yellow-300 outline-none"
                            placeholder="0">
                    </div>

                    <!-- OBSERVACIONES -->
                    <div>
                        <label class="text-sm text-yellow-300">Observaciones (opcional)</label>
                        <textarea name="observaciones" rows="2" class="w-full mt-1 bg-white/10 rounded-lg px-4 py-3 text-sm resize-none"
                            placeholder="Propinas, billetes sueltos, error de vuelto..."></textarea>
                    </div>

                    <!-- BOTÓN CONFIRMAR -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-500 hover:to-emerald-500 text-white font-black text-2xl py-6 rounded-xl shadow-2xl transition transform hover:scale-105">
                        CONFIRMAR CIERRE DE CAJA
                    </button>
                </div>
            </form>

            <!-- LISTA DE TICKETS -->
            <div class="max-h-64 overflow-y-auto space-y-2 mt-6 pt-4 border-t border-white/10">
                @foreach ($ventas as $v)
                    <div class="bg-white/5 rounded-lg p-3 text-xs">
                        <div class="flex justify-between font-bold">
                            <span>#{{ $v->numero_ticket }}</span>
                            <span class="text-yellow-400">Bs. {{ number_format($v->total, 0) }}</span>
                        </div>
                        <div class="text-gray-400 text-xs mt-1">
                            {{ $v->created_at->format('H:i') }}
                            @foreach ($v->detalles->take(2) as $d)
                                • {{ $d->cantidad }}×{{ $d->producto->nombre }}
                            @endforeach
                            @if ($v->detalles->count() > 2)
                                ...
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- VOLVER -->
            <div class="text-center pt-4">
                <a href="/pos" class="text-yellow-400 hover:text-yellow-300 underline text-sm">
                    ← Volver sin cerrar
                </a>
            </div>
        </div>
    </div>

</body>

</html>
