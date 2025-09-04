<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔑 Manajemen Token</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-3xl bg-white shadow-2xl rounded-2xl p-8">
        <!-- Header + Tombol Navigasi -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-indigo-700">🔑 Manajemen Token</h1>
            <a href="{{ route('admin.suara') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                📊 Pergi ke Halaman Suara
            </a>
        </div>

        <!-- Form Generate Token -->
        <form action="{{ route('admin.tokens.generate') }}" method="POST" class="flex flex-col md:flex-row gap-4 mb-6">
            @csrf
            <input type="number" name="jumlah" placeholder="Jumlah Token"
                class="w-full md:w-1/3 border-2 border-indigo-300 p-3 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            <button
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md transition">
                Generate Token
            </button>
        </form>

        <!-- Aksi -->
        <div class="flex flex-wrap gap-4 mb-6">
            <form id="deleteAllForm" action="{{ route('admin.tokens.delete') }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md transition">
                    Hapus Semua Token
                </button>
            </form>

            <a href="{{ route('admin.tokens.download') }}"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md transition">
                Unduh Token (CSV)
            </a>
        </div>

        <!-- Daftar Token -->
        <div class="bg-gray-100 rounded-xl p-6 shadow-inner">
            <h3 class="font-bold text-lg text-gray-800 mb-4">Daftar Token:</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @forelse($tokens as $token)
                <span class="bg-white shadow px-3 py-2 rounded-lg font-mono text-sm text-indigo-600 text-center">
                    {{ $token }}
                </span>
                @empty
                <p class="text-gray-600">Belum ada token.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- SweetAlert2 (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Toast helper
        const toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3200,
            timerProgressBar: true
        });

        // Success message
        @if(session('success'))
            toast.fire({
                icon: 'success',
                title: @json(session('success'))
            });
        @endif

        // Error message (jika ada)
        @if(session('error'))
            toast.fire({
                icon: 'error',
                title: @json(session('error'))
            });
        @endif

        // Validasi error dari Laravel (jika ada)
        @if ($errors->any())
            (() => {
                const errs = @json($errors->all());
                Swal.fire({
                    title: 'Validasi Gagal',
                    html: errs.join('<br>'),
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            })();
        @endif

        // Konfirmasi hapus semua token
        const deleteForm = document.getElementById('deleteAllForm');
        if (deleteForm) {
            deleteForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const form = this;

                Swal.fire({
                    title: 'Hapus semua token?',
                    text: 'Tindakan ini tidak bisa dibatalkan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        }
    </script>
</body>

</html>