@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-[#f5efe6] py-16">

        <div class="max-w-3xl mx-auto bg-white shadow-xl rounded-3xl p-10">

            <h1 class="text-4xl font-bold text-center mb-8">Contact Us</h1>

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <form action="/contact" method="POST">
                @csrf

                <label class="block font-semibold mt-4">Nama</label>
                <input type="text" name="name" class="w-full mt-2 p-3 border rounded-xl" required>

                <label class="block font-semibold mt-4">Email</label>
                <input type="email" name="email" class="w-full mt-2 p-3 border rounded-xl" required>

                <label class="block font-semibold mt-4">Pesan</label>
                <textarea name="message" rows="5" class="w-full mt-2 p-3 border rounded-xl" required></textarea>

                <button class="mt-6 w-full py-3 bg-[#d7b89c] text-black rounded-xl hover:bg-[#c6a88c] font-semibold">
                    Kirim Pesan
                </button>
            </form>

            <!-- TOMBOL KEMBALI KE home.blade.php -->
            <div class="mt-6 text-center">
                <a href="/home"
                    class="inline-block px-6 py-3 bg-black text-white rounded-xl hover:bg-gray-800 transition font-semibold">
                    ← Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>
@endsection