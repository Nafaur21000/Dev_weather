<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>Weather App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-sky-50 text-gray-800">
    <main class="text-center">
        <h1 class="text-4xl font-bold">Weather App</h1>
        <p class="mt-2 text-gray-600">Current weather and forecasts for your cities.</p>

        <nav class="mt-6 flex justify-center gap-4">
            <a href="{{ route('login') }}" class="text-sky-700 hover:underline">Login</a>
            <a href="{{ route('register') }}" class="text-sky-700 hover:underline">Register</a>
        </nav>
    </main>
</body>
</html>
