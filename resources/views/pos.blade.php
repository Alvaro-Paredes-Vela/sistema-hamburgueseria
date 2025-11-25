<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DRINK FOOD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        .title {
            font-family: 'Bebas Neue', cursive;
            letter-spacing: 3px;
        }

        /* Fondo más transparente y elegante */
        .fondo-epico {
            background: linear-gradient(rgba(0, 0, 0, 0.42), rgba(0, 0, 0, 0.68)),
                url('https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=1920&q=95') center/cover fixed;
        }

        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .product-card:hover {
            transform: translateY(-8px) scale(1.02);
        }
    </style>
</head>

<body class="min-h-screen fondo-epico text-white overflow-hidden">

    <!-- HEADER con borde amarillo más delgado -->
    <header class="sticky top-0 z-50 bg-black/85 backdrop-blur-xl border-b-2 border-yellow-400">
        <div class="max-w-7xl mx-auto px-5 py-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('img/logo.jpg') }}" alt="Logo"
                    class="w-28 h-28 rounded-full shadow-xl hover:scale-110 transition cursor-pointer select-none"
                    onclick="
                    
                            //let c = (window.clics || 0) + 1;
                            //window.clics = c;

                            // 3 toques → ADMIN
                            //if (c === 3) {
                                    //window.location = '/admin';
                            //}

                            // 5 toques → CIERRE DE CAJA
                            //if (c === 1) {
                                    //window.location = '/cierre';
                            //}

                            // Resetea después de 1.5 segundos por si tocás despacio
                            //setTimeout(() => { window.clics = 0; }, 1500);
                            ">
                <h1 class="title text-4xl md:text-5xl lg:text-6xl font-black italic">
                    <span class="text-orange-400"
                        style="text-shadow: 2px 2px 0 #000, -1px -1px 0 #000, 1px -1px 0 #000, -1px 1px 0 #000;">
                        DRINK
                    </span>
                    <span class="text-yellow-300 ml-2"
                        style="text-shadow: 2px 2px 0 #000, -1px -1px 0 #000, 1px -1px 0 #000, -1px 1px 0 #000;">
                        FOOD
                    </span>
                </h1>
            </div>
            <div class="text-right">
                <p class="text-white/70 text-xs uppercase">Cajero</p>
                <p class="text-yellow-300 text-xl font-black">{{ $cajero }}</p>

                <!-- BOTÓN CHICO DE CIERRE DE CAJA -->

            </div>
        </div>
    </header>

    <div class="flex h-[calc(100vh-72px)] pt-0 mt-[72px] overflow-hidden">


        <!-- CARRITO FIJO con borde amarillo más delgado -->
        <div
            class="w-96 fixed right-0 top-32 bottom-0 bg-black/60 backdrop-blur-xl border-l-2 border-yellow-400 p-6 overflow-y-auto">
            <div class="space-y-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-2xl font-black">ORDEN</h3>
                    <form action="{{ route('pos.nueva') }}" method="POST">
                        @csrf
                        <button class="text-xs bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full">Nueva</button>
                    </form>
                </div>

                <div class="space-y-3">
                    @forelse($carrito as $i => $item)
                        <div class="bg-white/10 rounded-xl p-4 flex justify-between items-center">
                            <div>
                                <p class="font-bold text-sm">{{ $item['nombre'] }}</p>
                                <p class="text-xs text-yellow-200">Bs.{{ number_format($item['precio'], 0) }} ×
                                    {{ $item['cantidad'] }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <form action="{{ route('pos.quitar') }}" method="POST">
                                    @csrf <input type="hidden" name="index" value="{{ $i }}">
                                    <button class="w-8 h-8 bg-red-600/80 rounded-full text-xs">-</button>
                                </form>
                                <span
                                    class="text-lg font-black text-yellow-400 w-10 text-center">{{ $item['cantidad'] }}</span>
                                <form action="{{ route('pos.agregar') }}" method="POST">
                                    @csrf <input type="hidden" name="producto_id" value="{{ $item['id'] }}">
                                    <button class="w-8 h-8 bg-green-600/80 rounded-full text-xs">+</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-white/40 py-20 text-sm">Carrito vacío</p>
                    @endforelse
                </div>

                <!-- Línea amarilla más delgada -->
                <div class="border-t-2 border-yellow-400/60 pt-6 mt-6">
                    <div class="flex justify-between mb-6">
                        <span class="text-2xl font-black">TOTAL</span>
                        <span class="text-5xl font-black text-yellow-400">Bs.{{ number_format($total, 0) }}</span>
                    </div>
                    <form action="{{ route('pos.cobrar') }}" method="POST">
                        @csrf
                        <button
                            class="w-full bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-400 hover:to-orange-500 text-black font-black text-4xl py-6 rounded-2xl shadow-2xl transition hover:scale-105">
                            COBRAR
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- PRODUCTOS CON SCROLL -->
        <div class="w-full mr-96 pl-8 pr-4 pt-0 overflow-y-auto">

            <div class="flex flex-wrap gap-4 justify-center mb-8">
                @foreach ($categorias as $cat)
                    <a href="{{ route('pos') }}?cat={{ $cat->id }}"
                        class="px-8 py-4 rounded-xl font-black text-lg transition-all hover:scale-105 {{ request('cat') == $cat->id || (!request('cat') && $loop->first) ? 'bg-yellow-500 text-black shadow-xl' : 'bg-white/15 backdrop-blur-md border border-white/20' }}">
                        {{ $cat->nombre }}
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-10">
                @foreach ($productos as $p)
                    <form action="{{ route('pos.agregar') }}" method="POST" class="product-card">
                        @csrf
                        <input type="hidden" name="producto_id" value="{{ $p->id }}">
                        <button type="submit" class="glass rounded-2xl overflow-hidden shadow-xl transition-all group">
                            <div class="h-48 relative overflow-hidden">
                                @if ($p->imagen)
                                    <img src="{{ Storage::url($p->imagen) }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                @else
                                    <div
                                        class="w-full h-full bg-gradient-to-br from-orange-600/70 to-red-700/70 flex items-center justify-center">
                                        <span
                                            class="text-7xl font-black text-white/80">{{ strtoupper(substr($p->nombre, 0, 2)) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4 text-center">
                                <h3 class="font-bold text-lg line-clamp-2 mb-1">{{ $p->nombre }}</h3>
                                <p class="text-3xl font-black text-yellow-400">Bs.{{ number_format($p->precio, 0) }}
                                </p>
                            </div>
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>

    <!-- MENSAJE VENTA -->
    @if (session('success'))
        <div class="fixed inset-0 bg-black/95 flex items-center justify-center z-50">
            <div class="bg-white/95 rounded-3xl p-16 text-center shadow-2xl border-4 border-yellow-400">
                <h2 class="text-8xl font-black text-orange-600 mb-4">¡VENDIDO!</h2>
                <p class="text-5xl font-black text-gray-800">{{ session('success') }}</p>
                <button onclick="this.parentElement.parentElement.remove()"
                    class="mt-10 bg-red-600 hover:bg-red-700 text-white px-16 py-6 rounded-full text-3xl font-black">
                    CERRAR
                </button>
            </div>
        </div>
    @endif
</body>

</html>
