@extends('vote.layout')

@section('title', 'Masukkan Token')

@section('content')
<form action="{{ route('vote.check') }}" method="POST" class="flex flex-col gap-4">
    @csrf
    <label for="token" class="font-semibold text-gray-700">Masukkan Token Anda</label>
    <input type="text" name="token" id="token"
        class="border-2 border-indigo-300 p-3 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
        placeholder="Contoh: ABC123">
    <button class="bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-semibold shadow-md transition">
        Masuk
    </button>
    @if(session('error'))
    <p class="text-red-500 text-sm mt-2">{{ session('error') }}</p>
    @endif
</form>
@endsection