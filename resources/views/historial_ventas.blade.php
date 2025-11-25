<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Ventas - DRINK FOOD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: #000;
            color: white;
            font-family: 'Courier New', monospace;
        }

        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(251, 146, 60, 0.4);
        }
    </style>
</head>

<body class="min-h-screen bg-black text-white">

    <div class="max-w-6xl mx-auto p-6">
        <div class="text-center mb-8">
            <h1 class="text-6xl font-black text-yellow-400">HISTORIAL DE VENTAS</h1>
            <p class="text-xl text-orange-400">Hoy: Bs. {{ number_format($total_dia, 0) }} • Mes: Bs.
                {{ number_format($total_mes, 0) }}</p>
        </div>

        <div class="space-y-4">
            @foreach ($ventas as $v)
                <div class="glass rounded-2xl p-6 hover:ring-4 hover:ring-yellow-400/50 transition-all">
                    <div class="flex justify-between items-center mb-3">
                        <div>
                            <span class="text-2xl font-black">#{{ $v->numero_ticket }}</span>
                            <span class="text-gray-400 ml-4">{{ $v->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="text-4xl font-black text-yellow-400">
                            Bs. {{ number_format($v->total, 0) }}
                        </div>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 text-sm">
                        @foreach ($v->detalles as $d)
                            <div class="bg-white/10 rounded-lg px-4 py-2">
                                <span class="font-bold">{{ $d->cantidad }}×</span> {{ $d->producto->nombre }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 text-center">
            {{ $ventas->links() }}
            <a href="/pos"
                class="inline-block mt-6 bg-orange-600 hover:bg-orange-500 px-8 py-4 rounded-full text-xl font-black">
                ← VOLVER AL POS
            </a>
        </div>
    </div>

</body>

</html>
