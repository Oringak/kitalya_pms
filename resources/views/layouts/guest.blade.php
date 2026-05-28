<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>UG PRISON FARM KITALYA MANAGEMENT SYSTEM</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-900 text-gray-100" style="font-family: 'Segoe UI', Arial, Helvetica, sans-serif;">
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-[1400px] rounded-2xl shadow-2xl overflow-hidden bg-white">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
