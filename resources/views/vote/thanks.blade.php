<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-r from-green-400 via-teal-500 to-blue-500 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-2xl text-center max-w-lg">
        <h1 class="text-3xl font-bold text-green-600 mb-4">✅ Terima Kasih!</h1>
        <p class="text-gray-700 text-lg mb-6">
            Suara Anda sudah berhasil disimpan.
            Partisipasi Anda sangat berarti untuk demokrasi!
        </p>
        <a href="{{ route('vote.index') }}"
            class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow-md font-semibold transition">
            Kembali ke Halaman Utama
        </a>
    </div>
</body>

</html>