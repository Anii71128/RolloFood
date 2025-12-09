@extends('layouts.app')

@section('content')

    <div class="max-w-2xl mx-auto bg-white shadow-xl p-8 rounded-2xl border border-[#e6d5c3]">

        <h1 class="text-3xl font-bold mb-6 text-[#4a2e2a]">Tambah Produk</h1>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block mb-1 font-semibold text-[#4a2e2a]">Nama Produk</label>
                <input type="text" name="name"
                    class="w-full p-3 border border-[#d6c2b3] rounded-xl bg-[#faf7f3] focus:ring-2 focus:ring-[#c8a98f] focus:border-[#c8a98f] transition">
            </div>

            <div>
                <label class="block mb-1 font-semibold text-[#4a2e2a]">Harga</label>
                <input type="number" name="price"
                    class="w-full p-3 border border-[#d6c2b3] rounded-xl bg-[#faf7f3] focus:ring-2 focus:ring-[#c8a98f] focus:border-[#c8a98f] transition">
            </div>

            <div>
                <label class="block mb-1 font-semibold text-[#4a2e2a]">Deskripsi</label>
                <textarea name="description" rows="4"
                    class="w-full p-3 border border-[#d6c2b3] rounded-xl bg-[#faf7f3] focus:ring-2 focus:ring-[#c8a98f] focus:border-[#c8a98f] transition"></textarea>
            </div>

            <div>
                <label class="block mb-1 font-semibold text-[#4a2e2a]">Gambar</label>
                <input type="file" name="image"
                    class="w-full border border-[#d6c2b3] p-2 rounded-xl bg-white cursor-pointer file:bg-[#4a2e2a] file:text-white file:py-2 file:px-4 file:border-0 file:rounded-lg">
            </div>

            <button
                class="w-full bg-[#4a2e2a] hover:bg-black transition text-white py-3 rounded-xl font-semibold shadow-lg">
                Simpan
            </button>

        </form>
    </div>

@endsection