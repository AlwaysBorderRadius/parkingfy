<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test React Integration</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/react/index.jsx'])
</head>
<body class="bg-gray-100 antialiased font-sans">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-2xl w-full mx-auto p-4">
            <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">Test de Integración React + Laravel + Vite</h1>
            
            <!-- Contenedor donde React se montará -->
            <div id="react-test-root"></div>
            
            <div class="mt-8 text-center">
                <a href="{{ url('/') }}" class="text-blue-500 hover:text-blue-700 underline">Volver al inicio</a>
            </div>
        </div>
    </div>
</body>
</html>
