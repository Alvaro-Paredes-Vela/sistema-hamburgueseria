<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drink Food - Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Inter:wght@500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .logo {
            font-family: 'Fredoka One', cursive;
        }

        .text-glow {
            text-shadow: 3px 3px 0 #000, -1px -1px 0 #000, 1px -1px 0 #000, -1px 1px 0 #000, 0 0 12px #000;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Fondo hamburguesa -->
    <div class="absolute inset-0 -z-10">
        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=1920&fit=crop&q=95" alt="Hamburguesa"
            class="w-full h-full object-cover opacity-90">
        <div class="absolute inset-0 bg-black/20"></div>
    </div>

    <div class="w-full max-w-5xl">
        <div class="grid lg:grid-cols-2 gap-8 items-center">

            <!-- LADO IZQUIERDO - Solo en PC (épico) -->
            <div class="hidden lg:flex flex-col items-center justify-center text-white">
                <h1 class="text-7xl xl:text-8xl font-bold logo text-glow leading-none">
                    DRINK <span class="text-yellow-400 text-glow">FOOD</span>
                </h1>
                <p class="text-4xl xl:text-5xl font-bold mt-4 text-glow">Hamburguesas que rompen</p>
                <div class="mt-8 text-7xl">Burger Fries Soda</div>
            </div>

            <!-- LADO DERECHO - Formulario CHICO y ELEGANTE -->
            <div class="bg-white/98 backdrop-blur-xl rounded-3xl shadow-2xl p-8 max-w-sm mx-auto">

                <!-- Logo en móvil -->
                <div class="text-center lg:hidden mb-6">
                    <img src="{{ asset('img/logo.jpg') }}" alt="Drink Food"
                        class="w-24 h-24 mx-auto rounded-full object-contain bg-white p-2 shadow-xl">
                    <h1 class="text-4xl font-bold logo text-orange-600 mt-3">Drink Food</h1>
                </div>

                <!-- Logo en PC -->
                <div class="hidden lg:block text-center mb-6">
                    <img src="{{ asset('img/logo.jpg') }}" alt="Drink Food"
                        class="w-28 h-28 mx-auto rounded-full object-contain bg-white p-3 shadow-2xl">
                </div>

                <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Iniciar Sesión</h2>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <input type="email" name="email" required autofocus value="{{ old('email') }}"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-600 focus:outline-none text-sm placeholder-gray-500"
                        placeholder="Correo electrónico">

                    <input type="password" name="password" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-600 focus:outline-none text-sm placeholder-gray-500"
                        placeholder="Contraseña">

                    <div class="flex items-center justify-between text-xs">
                        <label class="flex items-center text-gray-600">
                            <input type="checkbox" name="remember" class="w-4 h-4 mr-2 text-orange-600 rounded">
                            <span>Recordarme</span>
                        </label>
                        <a href="#" class="text-orange-600 hover:underline text-xs">¿Olvidaste?</a>
                    </div>

                    <button type="submit"
                        class="w-full bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white font-bold py-4 rounded-lg text-base shadow-lg transition transform hover:scale-105">
                        Ingresar
                    </button>

                    @if ($errors->any())
                        <div
                            class="bg-red-100 border border-red-400 text-red-700 text-center py-3 rounded text-xs font-medium">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <p class="text-center text-gray-600 text-sm mt-6">
                        ¿Primera vez?
                        <a href="{{ route('register') }}" class="text-orange-600 font-bold hover:underline">
                            Crear cuenta
                        </a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
