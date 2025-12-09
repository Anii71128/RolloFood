@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')

    <div class="max-w-2xl mx-auto bg-white border border-[#e6d5c3] p-8 shadow-xl rounded-2xl">

        <!-- NAMA PRODUK -->
        <h1 class="text-4xl font-extrabold mb-4 text-[#4a2e2a]">
            {{ $product->name }}
        </h1>

        <!-- GAMBAR PRODUK -->
        <div class="w-full h-72 bg-[#faf7f3] rounded-xl overflow-hidden shadow-md">
            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
        </div>

        <!-- HARGA -->
        <p class="text-2xl font-bold text-[#4a2e2a] mt-6">
            Harga:
            <span class="text-[#6b4f4f]">
                Rp {{ number_format($product->price) }}
            </span>
        </p>

        <!-- DESKRIPSI -->
        <p class="text-[#6d5a4d] mt-4 leading-relaxed bg-[#faf7f3] p-4 rounded-xl border border-[#e6d5c3]">
            {{ $product->description ?? 'Tidak ada deskripsi.' }}
        </p>

        <!-- KUMPULAN TOMBOL -->
        <div class="flex gap-4 mt-8">

            <!-- Tombol kembali -->
            <a href="{{ route('products.index') }}"
                class="bg-[#c8a98f] text-[#4a2e2a] font-semibold px-4 py-2 rounded-lg shadow hover:bg-[#b89278] transition">
                Kembali
            </a>

            <!-- Tombol edit -->
            <a href="{{ route('products.edit', $product->id) }}"
                class="bg-[#4a2e2a] text-white font-semibold px-4 py-2 rounded-lg shadow hover:bg-black transition">
                Edit
            </a>

            <!-- Tombol hapus -->
            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus produk ini?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                    class="bg-[#c8a98f] text-[#4a2e2a] font-semibold px-4 py-2 rounded-lg shadow hover:bg-[#b89278] transition">
                    Hapus
                </button>

            </form>

        </div>

    </div>

@endsection