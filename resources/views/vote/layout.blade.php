<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote - @yield('title')</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-700 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl p-6 md:p-10">
        <h1 class="text-2xl md:text-3xl font-bold text-center text-indigo-700 mb-6">
            🗳️ Sistem E-Voting
        </h1>

        {{-- Konten Halaman --}}
        @yield('content')
    </div>
</body>

</html>