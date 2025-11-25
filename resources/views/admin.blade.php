<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PANEL DEL JEFE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        .title {
            font-family: 'Bebas Neue', cursive;
            letter-spacing: 3px;
        }

        .fondo-epico {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.8)),
                url('https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=1920&q=95') center/cover fixed;
        }

        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body class="min-h-screen fondo-epico text-white">

    <!-- HEADER CHICO Y ELEGANTE -->
    <header class="sticky top-0 z-50 bg-black/90 backdrop-blur-md border-b-4 border-yellow-500">
        <div class="max-w-6xl mx-auto px-5 py-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('img/logo.jpg') }}" alt="Logo" class="w-14 h-14 rounded-full shadow-xl">
                <h1 class="title text-5xl">
                    <span class="text-orange-500">DRINK</span>
                    <span class="text-yellow-400">FOOD</span>
                </h1>
            </div>
            <div class="text-xl font-black text-yellow-300">PANEL ADMIN</div>
        </div>
    </header>

    <div class="max-w-2xl mx-auto p-6 space-y-8">

        <!-- NUEVA CATEGORÍA (CHICA) -->
        <div class="glass rounded-2xl p-6 border border-yellow-500/40">
            <h2 class="text-2xl font-black text-yellow-400 text-center mb-4">+ NUEVA CATEGORÍA</h2>
            <form action="{{ route('admin.categoria') }}" method="POST"
                class="flex flex-col sm:flex-row gap-3 items-center">
                @csrf
                <input name="nombre" type="text" required placeholder="Ej: Hamburguesas"
                    class="w-full px-5 py-3 rounded-lg bg-white/20 border border-white/30 text-white placeholder-white/60 focus:border-yellow-400 focus:outline-none">
                <input name="color" type="color" value="#f59e0b" class="w-14 h-14 rounded-lg cursor-pointer">
                <button
                    class="w-full sm:w-auto bg-yellow-500 hover:bg-yellow-400 text-black font-bold px-8 py-3 rounded-lg shadow-lg transition">
                    Crear
                </button>
            </form>
        </div>

        <!-- NUEVO PRODUCTO - 100% VERTICAL Y COMPACTO -->
        <div class="glass rounded-2xl p-8 border border-green-500/40">
            <h2 class="text-2xl font-black text-green-400 text-center mb-6">+ NUEVO PRODUCTO</h2>
            <form action="{{ route('admin.producto') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- FOTO -->
                <div class="text-center">
                    <div
                        class="mx-auto w-32 h-32 border-4 border-dashed border-white/30 rounded-2xl flex items-center justify-center bg-black/30">
                        <span class="text-6xl text-white/40">+</span>
                    </div>
                    <input name="foto" type="file" accept="image/*"
                        class="mt-3 block w-full text-sm file:mr-3 file:py-2 file:px-5 file:rounded-full file:bg-yellow-500 file:text-black file:font-bold">
                </div>

                <input name="nombre" type="text" required placeholder="Nombre del producto"
                    class="w-full px-5 py-4 rounded-lg bg-white/20 border border-white/30 text-white placeholder-white/60 focus:border-green-400 focus:outline-none">

                <input name="precio" type="number" step="1" required placeholder="Precio"
                    class="w-full px-5 py-4 rounded-lg bg-white/20 border border-white/30 text-white placeholder-white/60 focus:border-green-400 focus:outline-none">

                <select name="categoria_id" required
                    class="w-full px-5 py-4 rounded-lg bg-white/20 border border-white/30 text-white focus:border-green-400 focus:outline-none">
                    <option value="">Seleccionar categoría</option>
                    @foreach ($categorias as $c)
                        <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                    @endforeach
                </select>

                <button
                    class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-400 hover:to-emerald-500 text-white font-bold text-lg py-4 rounded-lg shadow-xl transition transform hover:scale-105">
                    GUARDAR PRODUCTO
                </button>
            </form>
        </div>

        <!-- LISTA DE PRODUCTOS CHICA Y LIMPIA -->
        <div>
            <h2 class="text-3xl font-black text-yellow-400 text-center mb-6">TUS PRODUCTOS ({{ $productos->count() }})
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach ($productos as $p)
                    <div class="glass rounded-xl overflow-hidden border border-white/10">
                        @if ($p->imagen)
                            <img src="{{ Storage::url($p->imagen) }}" class="w-full h-32 object-cover">
                        @else
                            <div
                                class="h-32 bg-gradient-to-br from-orange-600/60 to-red-700/60 flex items-center justify-center">
                                <span
                                    class="text-5xl font-black text-white/70">{{ strtoupper(substr($p->nombre, 0, 2)) }}</span>
                            </div>
                        @endif
                        <div class="p-4 text-center">
                            <h3 class="font-bold text-sm line-clamp-2 h-12">{{ $p->nombre }}</h3>
                            <p class="text-xl font-black text-yellow-400 my-2">Bs.{{ number_format($p->precio, 0) }}</p>
                            <p class="text-xs text-white/60 mb-3">{{ $p->categoria->nombre }}</p>
                            <form action="{{ route('admin.eliminar', $p->id) }}" method="POST" class="mt-2">
                                @csrf @method('DELETE')
                                <button
                                    class="w-full bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 rounded transition">
                                    ELIMINAR
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- VOLVER AL POS -->
        <div class="text-center pt-8">
            <a href="/pos"
                class="inline-block bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-400 hover:to-orange-500 text-black font-black text-2xl px-16 py-5 rounded-2xl shadow-2xl transition hover:scale-105">
                VOLVER AL POS
            </a>
        </div>
    </div>
</body>

</html>
