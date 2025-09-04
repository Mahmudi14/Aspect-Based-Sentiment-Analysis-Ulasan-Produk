<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📊 Perolehan Suara</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-5xl bg-white shadow-2xl rounded-2xl p-8">
        <!-- Judul -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-indigo-700">📊 Perolehan Suara</h1>
            <a href="{{ route('admin.tokens') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                🔑 Pergi ke Halaman Token
            </a>
        </div>

        <!-- Card Suara -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Paslon 1 -->
            <div class="bg-gray-50 shadow-md rounded-xl p-6 text-center hover:scale-105 transition">
                <img src="{{ asset('assets/img/1.png') }}" class="w-full h-56 object-cover rounded-xl shadow mb-4"
                    alt="Paslon 1">
                <h2 class="text-xl font-semibold text-gray-800">Paslon 1</h2>
                <p class="text-3xl font-bold text-green-600 mt-2">{{ $paslon1 }} Suara</p>
            </div>

            <!-- Paslon 2 -->
            <div class="bg-gray-50 shadow-md rounded-xl p-6 text-center hover:scale-105 transition">
                <img src="{{ asset('assets/img/2.png') }}" class="w-full h-56 object-cover rounded-xl shadow mb-4"
                    alt="Paslon 2">
                <h2 class="text-xl font-semibold text-gray-800">Paslon 2</h2>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $paslon2 }} Suara</p>
            </div>
        </div>
    </div>
</body>

</html>