@extends('vote.layout')

@section('title', 'Pilih Paslon')

@section('content')
<h2 class="text-xl font-semibold text-center text-gray-800 mb-6">Pilih Calon Ketua</h2>

<form id="voteForm" method="POST" action="{{ route('vote.store',$vote->token) }}">
    @csrf
    <div class="flex flex-col md:flex-row justify-center gap-6">
        <!-- Paslon 1 -->
        <button type="button" data-paslon="1" class="choose-btn bg-white text-gray-800 
                   w-full max-w-[700px] aspect-[16/9] 
                   flex flex-col items-center justify-center 
                   p-4 sm:p-6 rounded-xl shadow-2xl border border-gray-300 
                   transition hover:scale-105">
            <img src="{{ asset('assets/img/1.png') }}" class="w-full h-3/4 object-contain rounded mb-3">
            <span class="block font-bold text-lg sm:text-xl md:text-2xl">Paslon 1</span>
        </button>

        <!-- Paslon 2 -->
        <button type="button" data-paslon="2" class="choose-btn bg-white text-gray-800 
                   w-full max-w-[700px] aspect-[16/9] 
                   flex flex-col items-center justify-center 
                   p-4 sm:p-6 rounded-xl shadow-2xl border border-gray-300 
                   transition hover:scale-105">
            <img src="{{ asset('assets/img/2.png') }}" class="w-full h-3/4 object-contain rounded mb-3">
            <span class="block font-bold text-lg sm:text-xl md:text-2xl">Paslon 2</span>
        </button>
    </div>
</form>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.choose-btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            let paslon = this.getAttribute('data-paslon');

            Swal.fire({
                title: 'Konfirmasi Pilihan',
                text: 'Apakah Anda yakin memilih Paslon ' + paslon + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Pilih!',
                cancelButtonText: 'Batal',
                confirmButtonColor: paslon == "1" ? '#16a34a' : '#2563eb',
                cancelButtonColor: '#6b7280'
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.getElementById('voteForm');
                    let input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'paslon';
                    input.value = paslon;
                    form.appendChild(input);
                    form.submit();
                }
            });
        });
    });
</script>
@endsection