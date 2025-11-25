<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drink Food - {{ config('app.name', 'POS') }}</title>
    <meta name="description" content="Sistema de pedidos Drink Food">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="antialiased bg-gray-100">
    {{ $slot }}
    @livewireScripts
    @stack('scripts')
</body>

</html>
